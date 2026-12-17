<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table = 'bookings';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields = [
        'booking_code', 'user_id', 'event_id', 'booking_date', 'subtotal',
        'admin_fee', 'discount', 'total_amount', 'status', 'expired_at',
        'created_at', 'updated_at',
    ];
    protected $useTimestamps = true;

    protected $validationRules = [
        'id'           => 'permit_empty|is_natural_no_zero',
        'booking_code' => 'required|max_length[20]|is_unique[bookings.booking_code,id,{id}]',
        'user_id'      => 'required|integer',
        'event_id'     => 'required|integer',
        'total_amount' => 'required|decimal',
        'status'       => 'required|in_list[Pending,Paid,Expired,Cancelled,Refunded]',
    ];

    public function getByUser($userId)
    {
        return $this->where('user_id', $userId)
            ->orderBy('booking_date', 'DESC')
            ->findAll();
    }

    public function getWithDetails($bookingCode = null)
    {
        $builder = $this->builder()
            ->select('bookings.*, users.name as user_name, users.email, events.event_name, events.event_date, events.venue')
            ->join('users', 'users.id = bookings.user_id', 'left')
            ->join('events', 'events.id = bookings.event_id', 'left')
            ->where('bookings.deleted_at', null);
        if ($bookingCode !== null) {
            $builder->where('bookings.booking_code', $bookingCode);
        }
        return $builder->get()->getResultArray();
    }
}
