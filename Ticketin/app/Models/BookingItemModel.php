<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingItemModel extends Model
{
    protected $table = 'booking_items';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'booking_id', 'ticket_category_id', 'quantity', 'unit_price', 'subtotal',
        'attendee_name', 'attendee_email', 'created_at', 'updated_at',
    ];
    protected $useTimestamps = true;

    public function getByBooking($bookingId)
    {
        return $this->builder()
            ->select('booking_items.*, ticket_categories.ticket_name')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id', 'left')
            ->where('booking_items.booking_id', $bookingId)
            ->get()
            ->getResultArray();
    }
}
