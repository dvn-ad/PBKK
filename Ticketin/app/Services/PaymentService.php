<?php

namespace App\Services;

use App\Models\BookingModel;
use App\Models\PaymentModel;
use App\Models\PaymentLogModel;

class PaymentService
{
    protected $bookingModel;
    protected $paymentModel;
    protected $paymentLogModel;
    protected $db;

    public function __construct()
    {
        $this->bookingModel    = new BookingModel();
        $this->paymentModel    = new PaymentModel();
        $this->paymentLogModel = new PaymentLogModel();
        $this->db              = \Config\Database::connect();
    }

    /**
     * Memproses callback payment gateway: verifikasi signature, idempotency,
     * kecocokan nominal, lalu penerbitan e-ticket.
     */
    public function processCallback(array $callbackData): array
    {
        $reference = $callbackData['reference'] ?? null;
        $status    = $callbackData['status'] ?? null;
        $amount    = $callbackData['amount'] ?? null;
        $signature = $callbackData['signature'] ?? '';
        $eventId   = $callbackData['event_id'] ?? null;
        $payload   = json_encode($callbackData);

        // Idempotency: callback yang sama tidak diproses dua kali.
        if ($eventId !== null) {
            $existing = $this->paymentLogModel->where('gateway_event_id', $eventId)->first();
            if ($existing) {
                return ['status' => 'skipped', 'reason' => 'already processed'];
            }
        }

        $signatureValid = $this->verifySignature($signature, $payload);

        $logId = $this->paymentLogModel->insert([
            'payment_id'       => null,
            'gateway_event_id' => $eventId,
            'payload'          => $payload,
            'signature_valid'  => $signatureValid ? 1 : 0,
            'processed_at'     => date('Y-m-d H:i:s'),
            'created_at'       => date('Y-m-d H:i:s'),
        ], true);

        if (!$signatureValid) {
            return ['status' => 'rejected', 'reason' => 'invalid signature'];
        }

        $payment = $this->paymentModel->where('payment_reference', $reference)->first();
        if (!$payment) {
            return ['status' => 'rejected', 'reason' => 'payment not found'];
        }

        $this->paymentLogModel->update($logId, ['payment_id' => $payment['id']]);

        $booking = $this->bookingModel->find($payment['booking_id']);
        if (!$booking) {
            return ['status' => 'rejected', 'reason' => 'booking not found'];
        }

        if ($amount === null || (float) $amount !== (float) $booking['total_amount']) {
            return ['status' => 'rejected', 'reason' => 'amount mismatch'];
        }

        if (!in_array($status, ['Paid', 'Failed', 'Expired', 'Refunded'], true)) {
            return ['status' => 'rejected', 'reason' => 'invalid status'];
        }

        $current = $payment['payment_status'];
        if (!in_array($current, ['Pending', 'Expired'], true)) {
            return ['status' => 'skipped', 'reason' => 'already finalized'];
        }

        return $this->finalize($payment, $booking, $status);
    }

    /**
     * Verifikasi pembayaran manual oleh Super Admin.
     */
    public function markPaidManually(int $paymentId, int $adminId): array
    {
        $payment = $this->paymentModel->find($paymentId);
        if (!$payment) {
            return ['status' => 'rejected', 'reason' => 'payment not found'];
        }
        if ($payment['payment_status'] === 'Paid') {
            return ['status' => 'ok', 'reason' => 'already paid'];
        }

        $booking = $this->bookingModel->find($payment['booking_id']);
        if (!$booking || $booking['status'] !== 'Pending') {
            return ['status' => 'rejected', 'reason' => 'booking not pending'];
        }

        $this->paymentLogModel->insert([
            'payment_id'       => $payment['id'],
            'gateway_event_id' => 'manual-' . $payment['id'] . '-' . time(),
            'payload'          => json_encode([
                'source'   => 'manual-verification',
                'admin_id' => $adminId,
                'amount'   => $payment['amount'],
            ]),
            'signature_valid'  => 1,
            'processed_at'     => date('Y-m-d H:i:s'),
            'created_at'       => date('Y-m-d H:i:s'),
        ]);

        return $this->finalize($payment, $booking, 'Paid');
    }

    /**
     * Menyelesaikan pembayaran dalam satu transaksi database.
     */
    protected function finalize(array $payment, array $booking, string $status): array
    {
        $this->db->transBegin();

        try {
            $this->paymentModel->update($payment['id'], [
                'payment_status' => $status,
                'paid_at'        => $status === 'Paid' ? date('Y-m-d H:i:s') : null,
                'updated_at'     => date('Y-m-d H:i:s'),
            ]);

            if ($status === 'Paid') {
                // Pindahkan stok reserved -> sold selama booking masih Pending.
                \Config\Services::bookingservice()->confirmBookingStock($booking['id']);

                $this->bookingModel->update($booking['id'], [
                    'status'     => 'Paid',
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

                \Config\Services::ticketservice()->generateETickets($booking['id']);
            } elseif ($status === 'Expired') {
                \Config\Services::bookingservice()->releaseBookingStock($booking['id'], 'Expired');
            } elseif ($status === 'Refunded') {
                $this->bookingModel->update($booking['id'], [
                    'status'     => 'Refunded',
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }

            $this->db->transCommit();

            return [
                'status'     => 'ok',
                'payment_id' => $payment['id'],
                'booking_id' => $booking['id'],
            ];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Payment finalize failed: ' . $e->getMessage());

            return ['status' => 'error', 'reason' => 'internal error'];
        }
    }

    protected function verifySignature(string $signature, string $payload): bool
    {
        $secret = env('payment.webhookSecret');

        // Mode development: bila secret belum dikonfigurasi, callback diterima.
        // Untuk produksi wajib mengisi payment.webhookSecret di .env.
        if (!$secret) {
            return true;
        }

        return hash_equals(hash_hmac('sha256', $payload, $secret), $signature);
    }

    public function getPaymentsByBooking(int $bookingId)
    {
        return $this->paymentModel->getByBooking($bookingId);
    }

    public function getSuccessfulPaymentByBooking(int $bookingId)
    {
        return $this->paymentModel->getSuccessfulByBooking($bookingId);
    }
}
