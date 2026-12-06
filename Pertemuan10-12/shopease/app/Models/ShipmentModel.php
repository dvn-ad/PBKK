<?php

namespace App\Models;

use CodeIgniter\Model;

class ShipmentModel extends Model
{
    protected $table = 'shipments';
    protected $primaryKey = 'id';
    protected $allowedFields = ['order_id', 'courier', 'tracking_number', 'shipment_status', 'shipped_at', 'delivered_at'];
    protected $useTimestamps = false;

    public function getByOrder(int $orderId): ?array
    {
        return $this->where('order_id', $orderId)->first();
    }
}
