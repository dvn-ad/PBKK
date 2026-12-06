<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\TicketCategoryModel;

class BookingController extends BaseController
{
    public function create(int $eventId)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Login untuk memesan tiket.');
        }

        $eventModel = new EventModel();
        $event = $eventModel->where('id', $eventId)->where('status', 'published')->first();
        if (!$event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $ticketModel = new TicketCategoryModel();
        $tickets = $ticketModel->where('event_id', $eventId)
            ->where('status', 'active')
            ->findAll();

        return view('bookings/create', [
            'title' => 'Pesan Tiket - ' . $event['event_name'],
            'event' => $event,
            'tickets' => $tickets,
        ]);
    }

    public function store()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $validation = $this->validate([
            'event_id'           => 'required|integer',
            'ticket_category_id' => 'required|integer',
            'quantity'           => 'required|integer|greater_than[0]',
            'attendee_name'      => 'required|max_length[100]',
            'attendee_email'     => 'required|valid_email|max_length[150]',
        ]);
        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $eventId     = $this->request->getPost('event_id');
        $ticketId    = $this->request->getPost('ticket_category_id');
        $quantity    = (int) $this->request->getPost('quantity');
        $attendee    = $this->request->getPost('attendee_name');
        $attendeeEmail = $this->request->getPost('attendee_email');

        $ticketModel = new TicketCategoryModel();
        $ticket = $ticketModel->find($ticketId);
        if (!$ticket || $ticket['event_id'] != $eventId) {
            return redirect()->back()->with('error', 'Kategori tiket tidak valid.');
        }

        $available = $ticketModel->getAvailableStock($ticketId);
        if ($available < $quantity) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi. Sisa: ' . $available);
        }

        $bookingService = \Config\Services::bookingservice();
        try {
            $result = $bookingService->createBooking([
                'user_id'        => session()->get('user_id'),
                'event_id'       => $eventId,
                'items'          => [['ticket_category_id' => $ticketId, 'quantity' => $quantity]],
                'admin_fee'      => 5000,
                'discount'       => 0,
                'payment_method' => 'manual',
                'attendee_name'  => $attendee,
                'attendee_email' => $attendeeEmail,
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        // Store attendee info in session for next step (simplified)
        session()->setTempdata('pending_booking', [
            'booking_id'    => $result['booking_id'],
            'booking_code'  => $result['booking_code'],
            'attendee_name' => $attendee,
            'attendee_email'=> $attendeeEmail,
            'total_amount'  => $result['total_amount'],
        ], 300);

        return redirect()->to('/customer/payment/' . $result['booking_code'])->with('success', 'Booking dibuat. Silakan lakukan pembayaran.');
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        $userId = session()->get('user_id');
        $bookingService = \Config\Services::bookingservice();
        $bookings = $bookingService->getBookingsByUser($userId);
        return view('bookings/history', [
            'title' => 'Riwayat Pemesanan - TIKETIN',
            'bookings' => $bookings,
        ]);
    }

    public function detail(string $code)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        $bookingService = \Config\Services::bookingservice();
        $booking = $bookingService->getBookingByCode($code);
        if (!$booking) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        // Ensure ownership
        if ($booking[0]['user_id'] != session()->get('user_id') && session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/customer/bookings')->with('error', 'Bukan booking Anda.');
        }

        $bookingItemModel = new \App\Models\BookingItemModel();
        $items = $bookingItemModel->getByBooking($booking[0]['id']);

        return view('bookings/detail', [
            'title' => 'Detail Booking - TIKETIN',
            'booking' => $booking[0],
            'items' => $items,
        ]);
    }
}
