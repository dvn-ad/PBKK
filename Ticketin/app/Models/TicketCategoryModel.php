<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketCategoryModel extends Model
{
    protected $table = 'ticket_categories';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields = [
        'event_id', 'ticket_name', 'price', 'quota', 'reserved_qty', 'sold_qty',
        'max_per_order', 'sale_start', 'sale_end', 'status', 'created_at', 'updated_at',
    ];
    protected $useTimestamps = true;

    protected $validationRules = [
        'event_id'      => 'required|integer',
        'ticket_name'   => 'required|max_length[100]',
        'price'         => 'required|decimal',
        'quota'         => 'required|integer|greater_than_equal_to[0]',
        'max_per_order' => 'required|integer|greater_than[0]',
        'status'        => 'required|in_list[active,inactive]',
    ];

    public function getByEvent($eventId)
    {
        return $this->where('event_id', $eventId)
            ->where('status', 'active')
            ->orderBy('ticket_name', 'ASC')
            ->findAll();
    }

    public function getAvailableStock($ticketCategoryId)
    {
        $row = $this->select('quota, reserved_qty, sold_qty')
            ->where('id', $ticketCategoryId)
            ->first();
        if (!$row) {
            return 0;
        }
        return (int) $row['quota'] - (int) $row['reserved_qty'] - (int) $row['sold_qty'];
    }
}
