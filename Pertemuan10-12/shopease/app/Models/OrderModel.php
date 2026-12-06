<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id', 'address_id', 'order_number', 'order_date', 'subtotal',
        'shipping_cost', 'total', 'order_status', 'notes'
    ];
    protected $useTimestamps = true;

    public function getOrdersByUser(int $userId): array
    {
        return $this->where('user_id', $userId)->orderBy('created_at', 'DESC')->findAll();
    }

    public function getAllOrders(): array
    {
        return $this->select('orders.*, users.name as user_name, users.email as user_email')
            ->join('users', 'users.id = orders.user_id')
            ->orderBy('orders.created_at', 'DESC')
            ->findAll();
    }

    public function getDashboardStats(): array
    {
        $totalOrders = $this->countAllResults();
        $pending = $this->where('order_status', 'pending_payment')->countAllResults();
        $processing = $this->where('order_status', 'processing')->countAllResults();
        $completed = $this->where('order_status', 'completed')->countAllResults();
        $totalSales = $this->selectSum('total')->where('order_status', 'completed')->first()['total'] ?? 0;

        return [
            'total_orders'  => $totalOrders,
            'pending'       => $pending,
            'processing'    => $processing,
            'completed'     => $completed,
            'total_sales'   => $totalSales,
        ];
    }
}
