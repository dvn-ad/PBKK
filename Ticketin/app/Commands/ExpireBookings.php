<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class ExpireBookings extends BaseCommand
{
    protected $group       = 'Booking';
    protected $name        = 'booking:expire';
    protected $description = 'Membatalkan booking Pending yang melewati batas waktu pembayaran dan melepas stoknya.';

    public function run(array $params)
    {
        $count = \Config\Services::bookingservice()->expirePendingBookings();
        CLI::write($count . ' booking kedaluwarsa diproses.', 'yellow');
    }
}
