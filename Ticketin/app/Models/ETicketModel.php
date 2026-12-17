<?php

namespace App\Models;

use CodeIgniter\Model;

class ETicketModel extends Model
{
    protected $table = 'e_tickets';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields = [
        'booking_item_id', 'ticket_code', 'attendee_name', 'attendee_email',
        'status', 'issued_at', 'created_at',
    ];
    protected $useTimestamps = true;

    protected $validationRules = [
        'id'              => 'permit_empty|is_natural_no_zero',
        'booking_item_id' => 'required|integer',
        'ticket_code'     => 'required|max_length[50]|is_unique[e_tickets.ticket_code,id,{id}]',
        'status'          => 'required|in_list[Valid,Used,Cancelled]',
    ];

    public function getByBookingItem($bookingItemId)
    {
        return $this->where('booking_item_id', $bookingItemId)->first();
    }

    public function getValidByTicketCode($ticketCode)
    {
        return $this->where('ticket_code', $ticketCode)
            ->where('status', 'Valid')
            ->first();
    }
}
