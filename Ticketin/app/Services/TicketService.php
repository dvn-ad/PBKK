<?php

namespace App\Services;

use App\Models\BookingItemModel;
use App\Models\ETicketModel;

class TicketService
{
    protected $bookingItemModel;
    protected $eTicketModel;

    public function __construct()
    {
        $this->bookingItemModel = new BookingItemModel();
        $this->eTicketModel     = new ETicketModel();
    }

    /**
     * Generate e-ticket setelah pembayaran terverifikasi.
     * Setiap booking item menghasilkan satu e-ticket per kuantitas.
     */
    public function generateETickets(int $bookingId): array
    {
        $items = $this->bookingItemModel->getByBooking($bookingId);
        $generated = [];

        foreach ($items as $item) {
            // Idempoten: lewati item yang sudah memiliki e-ticket.
            $existingCount = $this->eTicketModel
                ->where('booking_item_id', $item['id'])
                ->countAllResults();
            if ($existingCount > 0) {
                continue;
            }

            $attendeeName  = $item['attendee_name'] ?? null;
            $attendeeEmail = $item['attendee_email'] ?? null;

            if (!$attendeeName) {
                $attendeeName = 'Peserta';
            }

            for ($i = 0; $i < (int) $item['quantity']; $i++) {
                $ticketCode = 'TKT' . strtoupper(bin2hex(random_bytes(8)));
                $qrToken    = bin2hex(random_bytes(32)); // token acak yang sulit ditebak

                $this->eTicketModel->insert([
                    'booking_item_id' => $item['id'],
                    'ticket_code'     => $ticketCode,
                    'attendee_name'   => $attendeeName,
                    'attendee_email'  => $attendeeEmail,
                    'qr_token'        => $qrToken,
                    'status'          => 'Valid',
                    'issued_at'       => date('Y-m-d H:i:s'),
                    'created_at'      => date('Y-m-d H:i:s'),
                ]);

                $generated[] = [
                    'ticket_code' => $ticketCode,
                    'qr_token'    => $qrToken,
                ];
            }
        }

        return $generated;
    }

    public function getTicketByQrToken(string $qrToken)
    {
        return $this->eTicketModel->getValidByQrToken($qrToken);
    }

    public function markUsed(int $eTicketId): bool
    {
        return $this->eTicketModel->update($eTicketId, [
            'status'     => 'Used',
            'updated_at' => date('Y-m-d H:i:s'),
        ]) !== false;
    }
}
