<?php

namespace App\Controllers;

use App\Models\BookingItemModel;
use App\Models\ETicketModel;
use App\Models\PaymentModel;
use Config\DomPDF;

class ETicketController extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userId = session()->get('user_id');
        $db = \Config\Database::connect();
        $tickets = $db->table('e_tickets')
            ->select('e_tickets.*, bookings.booking_code, events.event_name, events.event_date, events.venue, ticket_categories.ticket_name')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id', 'left')
            ->join('bookings', 'bookings.id = booking_items.booking_id', 'left')
            ->join('events', 'events.id = bookings.event_id', 'left')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id', 'left')
            ->where('bookings.user_id', $userId)
            ->orderBy('e_tickets.created_at', 'DESC')
            ->get()->getResultArray();

        $qrService = \Config\Services::qrcodeservice();
        foreach ($tickets as &$ticket) {
            $ticket['qr_data_url'] = $qrService->generateDataUrl($ticket['qr_token'], 180);
        }
        unset($ticket);

        return view('etickets/index', [
            'title' => 'Tiket Saya - TIKETIN',
            'tickets' => $tickets,
        ]);
    }

    public function pdf(string $ticketCode)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $eTicketModel = new ETicketModel();
        $ticket = $eTicketModel->where('ticket_code', $ticketCode)->first();
        if (!$ticket) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $db = \Config\Database::connect();
        $ticket = $db->table('e_tickets')
            ->select('e_tickets.*, bookings.booking_code, events.event_name, events.event_date, events.start_time, events.end_time, events.venue, events.address, ticket_categories.ticket_name')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id', 'left')
            ->join('bookings', 'bookings.id = booking_items.booking_id', 'left')
            ->join('events', 'events.id = bookings.event_id', 'left')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id', 'left')
            ->where('e_tickets.ticket_code', $ticketCode)
            ->get()->getRowArray();

        if (!$ticket || $ticket['booking_item_id'] === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Verify ownership (unless admin)
        $bookingModel = new \App\Models\BookingModel();
        $booking = $bookingModel->getWithDetails($ticket['booking_code']);
        if ($booking && $booking[0]['user_id'] != session()->get('user_id') && session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/customer/tickets')->with('error', 'Bukan tiket Anda.');
        }

        $qrCodeService = \Config\Services::qrcodeservice();
        $qrHtml = $qrCodeService->generateHtmlTable($ticket['qr_token'], 4);

        $html = view('etickets/pdf', [
            'ticket' => $ticket,
            'qrHtml' => $qrHtml,
        ]);

        $pdf = new \Dompdf\Dompdf();
        $pdf->loadHtml($html);
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();
        return $pdf->stream("tiket_{$ticket['ticket_code']}.pdf", ['Attachment' => false]);
    }
}
