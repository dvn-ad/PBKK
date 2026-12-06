<?php

namespace App\Services;

use App\Models\BookingModel;
use App\Models\PaymentModel;
use App\Models\ETicketModel;
use App\Models\CheckInModel;

class ReportService
{
    protected $bookingModel;
    protected $paymentModel;
    protected $eTicketModel;
    protected $checkInModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->paymentModel = new PaymentModel();
        $this->eTicketModel = new ETicketModel();
        $this->checkInModel = new CheckInModel();
    }

    public function getSalesSummary(string $startDate, string $endDate): array
    {
        $db = \Config\Database::connect();
        $query = $db->table('bookings')
            ->select('SUM(total_amount) as total_revenue, COUNT(*) as total_bookings')
            ->where('status', 'Paid')
            ->where('booking_date >=', $startDate)
            ->where('booking_date <=', $endDate)
            ->get()
            ->getRowArray();

        return [
            'total_revenue'   => (float) ($query['total_revenue'] ?? 0),
            'total_bookings'  => (int) ($query['total_bookings'] ?? 0),
        ];
    }

    public function getSalesPerEvent(string $startDate, string $endDate): array
    {
        $db = \Config\Database::connect();
        return $db->table('bookings')
            ->select('events.event_name, SUM(bookings.total_amount) as revenue, COUNT(*) as bookings')
            ->join('events', 'events.id = bookings.event_id', 'left')
            ->where('bookings.status', 'Paid')
            ->where('bookings.booking_date >=', $startDate)
            ->where('bookings.booking_date <=', $endDate)
            ->groupBy('events.id')
            ->orderBy('revenue', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getSalesPerTicketCategory(string $startDate, string $endDate): array
    {
        $db = \Config\Database::connect();
        return $db->table('booking_items')
            ->select('ticket_categories.ticket_name, SUM(booking_items.quantity) as qty, SUM(booking_items.subtotal) as revenue')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id', 'left')
            ->join('bookings', 'bookings.id = booking_items.booking_id', 'left')
            ->where('bookings.status', 'Paid')
            ->where('bookings.booking_date >=', $startDate)
            ->where('bookings.booking_date <=', $endDate)
            ->groupBy('ticket_categories.id')
            ->orderBy('revenue', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getAttendeeList(string $eventId, string $startDate, string $endDate): array
    {
        $db = \Config\Database::connect();
        $builder = $db->table('e_tickets')
            ->select('e_tickets.ticket_code, e_tickets.attendee_name, e_tickets.attendee_email, e_tickets.status, events.event_name')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id', 'left')
            ->join('bookings', 'bookings.id = booking_items.booking_id', 'left')
            ->join('events', 'events.id = bookings.event_id', 'left')
            ->where('bookings.status', 'Paid');

        if ((int) $eventId > 0) {
            $builder->where('events.id', $eventId);
        }

        return $builder->get()->getResultArray();
    }

    public function getAttendanceReport(string $startDate, string $endDate): array
    {
        $db = \Config\Database::connect();
        return $db->table('check_ins')
            ->select('check_ins.checkin_time, e_tickets.ticket_code, e_tickets.attendee_name, events.event_name, users.name as officer_name')
            ->join('e_tickets', 'e_tickets.id = check_ins.e_ticket_id', 'left')
            ->join('bookings', 'bookings.id = (SELECT booking_id FROM booking_items WHERE id = e_tickets.booking_item_id)', 'left')
            ->join('events', 'events.id = bookings.event_id', 'left')
            ->join('users', 'users.id = check_ins.officer_id', 'left')
            ->where('check_ins.checkin_time >=', $startDate)
            ->where('check_ins.checkin_time <=', $endDate)
            ->orderBy('check_ins.checkin_time', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getCustomerStats(int $userId): array
    {
        $db = \Config\Database::connect();

        $totalBookings = (int) $db->table('bookings')
            ->where('user_id', $userId)
            ->where('deleted_at', null)
            ->countAllResults();

        $paidBookings = (int) $db->table('bookings')
            ->where('user_id', $userId)
            ->where('status', 'Paid')
            ->where('deleted_at', null)
            ->countAllResults();

        $ticketsOwned = (int) $db->table('e_tickets')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id')
            ->join('bookings', 'bookings.id = booking_items.booking_id')
            ->where('bookings.user_id', $userId)
            ->countAllResults();

        return [
            'total_bookings' => $totalBookings,
            'paid_bookings'  => $paidBookings,
            'tickets_owned'  => $ticketsOwned,
        ];
    }

    /**
     * Ringkasan dashboard organizer: daftar acara + agregat statistik.
     */
    public function getOrganizerSummary(int $organizerId): array
    {
        $db = \Config\Database::connect();

        $events = $db->table('events')
            ->select('events.*, event_categories.category_name')
            ->join('event_categories', 'event_categories.id = events.category_id', 'left')
            ->where('events.organizer_id', $organizerId)
            ->where('events.deleted_at', null)
            ->orderBy('events.event_date', 'DESC')
            ->get()->getResultArray();

        $stats = [
            'total_events' => count($events),
            'quota'        => 0,
            'sold'         => 0,
            'available'    => 0,
            'revenue'      => 0.0,
            'attendees'    => 0,
        ];

        if (empty($events)) {
            return ['events' => [], 'stats' => $stats];
        }

        $eventIds = array_column($events, 'id');

        $tickets = $db->table('ticket_categories')
            ->select('event_id, SUM(quota) AS quota, SUM(sold_qty) AS sold, SUM(reserved_qty) AS reserved')
            ->whereIn('event_id', $eventIds)
            ->where('deleted_at', null)
            ->groupBy('event_id')
            ->get()->getResultArray();
        $ticketMap = array_column($tickets, null, 'event_id');

        $revenues = $db->table('bookings')
            ->select('event_id, SUM(total_amount) AS revenue')
            ->whereIn('event_id', $eventIds)
            ->where('status', 'Paid')
            ->where('deleted_at', null)
            ->groupBy('event_id')
            ->get()->getResultArray();
        $revenueMap = array_column($revenues, 'revenue', 'event_id');

        foreach ($events as &$event) {
            $t = $ticketMap[$event['id']] ?? ['quota' => 0, 'sold' => 0, 'reserved' => 0];
            $event['quota']     = (int) $t['quota'];
            $event['sold']      = (int) $t['sold'];
            $event['reserved']  = (int) $t['reserved'];
            $event['available'] = max(0, $event['quota'] - $event['sold'] - $event['reserved']);
            $event['revenue']   = (float) ($revenueMap[$event['id']] ?? 0);

            $stats['quota']     += $event['quota'];
            $stats['sold']      += $event['sold'];
            $stats['available'] += $event['available'];
            $stats['revenue']   += $event['revenue'];
        }
        unset($event);

        $stats['attendees'] = (int) $db->table('e_tickets')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id')
            ->join('bookings', 'bookings.id = booking_items.booking_id')
            ->whereIn('bookings.event_id', $eventIds)
            ->where('bookings.status', 'Paid')
            ->countAllResults();

        return ['events' => $events, 'stats' => $stats];
    }

    public function getOrganizerEvents(int $organizerId): array
    {
        return $this->getOrganizerSummary($organizerId)['events'];
    }

    public function getOrganizerStats(int $organizerId): array
    {
        return $this->getOrganizerSummary($organizerId)['stats'];
    }

    public function getOfficerStats(): array
    {
        $db = \Config\Database::connect();
        $today = date('Y-m-d 00:00:00');

        return [
            'checked_today' => (int) $db->table('check_ins')->where('checkin_time >=', $today)->countAllResults(),
            'valid'         => (int) $db->table('e_tickets')->where('status', 'Valid')->countAllResults(),
            'used'          => (int) $db->table('e_tickets')->where('status', 'Used')->countAllResults(),
        ];
    }

    public function getDashboardStats(): array
    {
        $db = \Config\Database::connect();
        $totalEvents  = (int) $db->table('events')->countAllResults();
        $totalTickets = (int) $db->table('ticket_categories')->select('SUM(quota) as q')->get()->getRow()->q ?? 0;
        $totalSold    = (int) $db->table('ticket_categories')->select('SUM(sold_qty) as q')->get()->getRow()->q ?? 0;
        $revenue      = (float) $db->table('bookings')->where('status', 'Paid')->select('SUM(total_amount) as t')->get()->getRow()->t ?? 0;
        $totalBookings= (int) $db->table('bookings')->where('status', 'Paid')->countAllResults();

        return [
            'total_events'  => $totalEvents,
            'total_tickets' => $totalTickets,
            'total_sold'    => $totalSold,
            'revenue'       => $revenue,
            'total_bookings'=> $totalBookings,
        ];
    }

    public function getRecentTransactions(int $limit = 10): array
    {
        $db = \Config\Database::connect();
        return $db->table('bookings')
            ->select('bookings.booking_code, bookings.total_amount, bookings.status, bookings.booking_date, users.name as user_name, events.event_name')
            ->join('users', 'users.id = bookings.user_id', 'left')
            ->join('events', 'events.id = bookings.event_id', 'left')
            ->orderBy('bookings.booking_date', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }
}
