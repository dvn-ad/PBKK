<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields = [
        'booking_id', 'payment_reference', 'payment_method', 'amount',
        'payment_status', 'paid_at', 'created_at',
    ];
    protected $useTimestamps = true;

    protected $validationRules = [
        'id'               => 'permit_empty|is_natural_no_zero',
        'booking_id'       => 'required|integer',
        'payment_reference'=> 'required|max_length[100]|is_unique[payments.payment_reference,id,{id}]',
        'payment_method'   => 'required|max_length[50]',
        'amount'           => 'required|decimal',
        'payment_status'   => 'required|in_list[Pending,Paid,Failed,Expired,Refunded]',
    ];

    public function getByBooking($bookingId)
    {
        return $this->where('booking_id', $bookingId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    public function getSuccessfulByBooking($bookingId)
    {
        return $this->where('booking_id', $bookingId)
            ->where('payment_status', 'Paid')
            ->first();
    }
}
