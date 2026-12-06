<?php

namespace App\Services;

use App\Models\BookingModel;
use App\Models\BookingItemModel;
use App\Models\TicketCategoryModel;
use App\Models\PaymentModel;
use App\Models\ETicketModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class BookingService
{
    protected $bookingModel;
    protected $bookingItemModel;
    protected $ticketCategoryModel;
    protected $paymentModel;
    protected $eTicketModel;
    protected $db;

    public function __construct()
    {
        $this->bookingModel        = new BookingModel();
        $this->bookingItemModel    = new BookingItemModel();
        $this->ticketCategoryModel = new TicketCategoryModel();
        $this->paymentModel        = new PaymentModel();
        $this->eTicketModel        = new ETicketModel();
        $this->db                  = \Config\Database::connect();
    }

    /**
     * Membuat booking + reservasi stok dalam satu transaksi.
     * Stok dikunci dengan SELECT ... FOR UPDATE untuk mencegah overselling.
     */
    public function createBooking(array $data)
    {
        $userId        = $data['user_id'];
        $eventId       = $data['event_id'];
        $items         = $data['items']; // [['ticket_category_id'=>x, 'quantity'=>y], ...]
        $adminFee      = $data['admin_fee'] ?? 0;
        $discount      = $data['discount'] ?? 0;
        $attendeeName  = $data['attendee_name'] ?? 'Peserta';
        $attendeeEmail = $data['attendee_email'] ?? '';

        $bookingCode = 'TKIN' . strtoupper(bin2hex(random_bytes(6)));
        $expiryMinutes = (int) (env('booking.expiryMinutes') ?: 15);
        $expiredAt   = date('Y-m-d H:i:s', strtotime('+' . $expiryMinutes . ' minutes'));
        $now         = date('Y-m-d H:i:s');

        $this->db->transBegin();

        try {
            $subtotal = 0;
            $prepared = [];

            foreach ($items as $item) {
                $quantity = (int) $item['quantity'];

                // Kunci baris stok agar perubahan paralel tidak menyebabkan overselling.
                $tc = $this->db->query(
                    'SELECT * FROM ticket_categories WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
                    [$item['ticket_category_id']]
                )->getRowArray();

                if (!$tc || $tc['event_id'] != $eventId) {
                    throw new \InvalidArgumentException('Kategori tiket tidak valid untuk acara ini.');
                }
                if ($tc['status'] !== 'active') {
                    throw new \RuntimeException('Kategori tiket sedang tidak dijual.');
                }
                if (!empty($tc['sale_start']) && $now < $tc['sale_start']) {
                    throw new \RuntimeException('Penjualan tiket belum dimulai.');
                }
                if (!empty($tc['sale_end']) && $now > $tc['sale_end']) {
                    throw new \RuntimeException('Periode penjualan tiket sudah berakhir.');
                }
                if ($quantity > (int) $tc['max_per_order']) {
                    throw new \RuntimeException('Maksimal pembelian untuk kategori ini adalah ' . (int) $tc['max_per_order'] . ' tiket.');
                }

                $available = (int) $tc['quota'] - (int) $tc['reserved_qty'] - (int) $tc['sold_qty'];
                if ($available < $quantity) {
                    throw new \RuntimeException('Stok tiket ' . $tc['ticket_name'] . ' tidak mencukupi.');
                }

                $subtotal += (float) $tc['price'] * $quantity;
                $prepared[] = ['ticket' => $tc, 'quantity' => $quantity];
            }

            $totalAmount = $subtotal + (float) $adminFee - (float) $discount;

            $bookingId = $this->bookingModel->insert([
                'booking_code' => $bookingCode,
                'user_id'      => $userId,
                'event_id'     => $eventId,
                'booking_date' => $now,
                'subtotal'     => $subtotal,
                'admin_fee'    => $adminFee,
                'discount'     => $discount,
                'total_amount' => $totalAmount,
                'status'       => 'Pending',
                'expired_at'   => $expiredAt,
                'created_at'   => $now,
                'updated_at'   => $now,
            ], true);

            foreach ($prepared as $entry) {
                $tc = $entry['ticket'];
                $quantity = $entry['quantity'];

                $this->bookingItemModel->insert([
                    'booking_id'         => $bookingId,
                    'ticket_category_id' => $tc['id'],
                    'quantity'           => $quantity,
                    'unit_price'         => $tc['price'],
                    'subtotal'           => (float) $tc['price'] * $quantity,
                    'attendee_name'      => $attendeeName,
                    'attendee_email'     => $attendeeEmail,
                    'created_at'         => $now,
                ]);

                // Reservasi stok (atomik, masih di dalam transaksi).
                $this->ticketCategoryModel->update($tc['id'], [
                    'reserved_qty' => (int) $tc['reserved_qty'] + $quantity,
                    'updated_at'   => $now,
                ]);
            }

            $paymentRef = 'PAY' . strtoupper(bin2hex(random_bytes(6)));
            $this->paymentModel->insert([
                'booking_id'        => $bookingId,
                'payment_reference' => $paymentRef,
                'payment_method'    => $data['payment_method'] ?? 'manual',
                'amount'            => $totalAmount,
                'payment_status'    => 'Pending',
                'created_at'        => $now,
            ]);

            $this->db->transCommit();

            return [
                'booking_id'        => $bookingId,
                'booking_code'      => $bookingCode,
                'payment_reference' => $paymentRef,
                'total_amount'      => $totalAmount,
                'expired_at'        => $expiredAt,
            ];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Pindahkan stok dari reserved menjadi sold saat pembayaran sukses.
     * Harus dipanggil selagi booking masih berstatus Pending agar idempoten.
     */
    public function confirmBookingStock(int $bookingId): bool
    {
        $booking = $this->bookingModel->find($bookingId);
        if (!$booking || $booking['status'] !== 'Pending') {
            return false;
        }

        $items = $this->bookingItemModel->where('booking_id', $bookingId)->findAll();
        $now   = date('Y-m-d H:i:s');

        foreach ($items as $item) {
            $tc = $this->db->query(
                'SELECT quota, reserved_qty, sold_qty FROM ticket_categories WHERE id = ? FOR UPDATE',
                [$item['ticket_category_id']]
            )->getRowArray();

            if (!$tc) {
                continue;
            }

            $quantity    = (int) $item['quantity'];
            $newReserved = max(0, (int) $tc['reserved_qty'] - $quantity);
            $newSold     = min((int) $tc['quota'], (int) $tc['sold_qty'] + $quantity);

            $this->db->table('ticket_categories')
                ->where('id', $item['ticket_category_id'])
                ->update([
                    'reserved_qty' => $newReserved,
                    'sold_qty'     => $newSold,
                    'updated_at'   => $now,
                ]);
        }

        return true;
    }

    /**
     * Lepaskan stok yang direservasi untuk booking yang batal/kedaluwarsa.
     */
    public function releaseBookingStock(int $bookingId, string $newStatus = 'Cancelled')
    {
        $booking = $this->bookingModel->find($bookingId);
        if (!$booking || $booking['status'] !== 'Pending') {
            return false;
        }

        $items = $this->bookingItemModel->where('booking_id', $bookingId)->findAll();
        try {
            $this->db->transBegin();
            foreach ($items as $item) {
                $tc = $this->ticketCategoryModel->find($item['ticket_category_id']);
                if ($tc) {
                    $newReserved = max(0, (int) $tc['reserved_qty'] - (int) $item['quantity']);
                    $this->ticketCategoryModel->update($tc['id'], [
                        'reserved_qty' => $newReserved,
                        'updated_at'   => date('Y-m-d H:i:s'),
                    ]);
                }
            }
            $this->bookingModel->update($bookingId, [
                'status'     => $newStatus,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $this->db->transCommit();
            return true;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function getBookingByCode(string $code)
    {
        return $this->bookingModel->getWithDetails($code);
    }

    public function getBookingsByUser(int $userId)
    {
        return $this->bookingModel->getByUser($userId);
    }

    /**
     * Batalkan booking Pending yang melewati batas waktu pembayaran.
     */
    public function expirePendingBookings()
    {
        $now = date('Y-m-d H:i:s');
        $expired = $this->bookingModel
            ->where('status', 'Pending')
            ->where('expired_at <', $now)
            ->findAll();

        foreach ($expired as $booking) {
            $this->releaseBookingStock($booking['id'], 'Expired');
        }
        return count($expired);
    }
}
