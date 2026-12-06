<?php

namespace Config;

use CodeIgniter\Config\BaseService;

class Services extends BaseService
{
    public static function bookingservice($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('bookingservice');
        }
        return new \App\Services\BookingService();
    }

    public static function paymentservice($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('paymentservice');
        }
        return new \App\Services\PaymentService();
    }

    public static function ticketservice($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('ticketservice');
        }
        return new \App\Services\TicketService();
    }

    public static function qrcodeservice($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('qrcodeservice');
        }
        return new \App\Services\QRCodeService();
    }

    public static function reportservice($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('reportservice');
        }
        return new \App\Services\ReportService();
    }
}
