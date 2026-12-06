<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'order_id', 'method', 'amount', 'proof_file', 'payment_status', 'verified_by', 'verified_at'
    ];
    protected $useTimestamps = false;

    public function getByOrder(int $orderId): ?array
    {
        return $this->where('order_id', $orderId)->first();
    }

    public function getPendingVerification(): array
    {
        return $this->where('payment_status', 'submitted')->findAll();
    }
}
