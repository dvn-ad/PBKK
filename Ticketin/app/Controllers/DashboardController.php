<?php

namespace App\Controllers;

class DashboardController extends BaseController
{
    /**
     * Redirect ke dashboard sesuai role pengguna.
     */
    public function index()
    {
        $role = session()->get('role_name');

        return match ($role) {
            'Super Admin'     => redirect()->to('/admin/dashboard'),
            'Event Organizer' => redirect()->to('/organizer/dashboard'),
            'Ticket Officer'  => redirect()->to('/officer/dashboard'),
            default           => redirect()->to('/customer/dashboard'),
        };
    }

    public function admin()
    {
        if (session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/dashboard');
        }

        $reportService = \Config\Services::reportservice();
        $stats = $reportService->getDashboardStats();
        $recent = $reportService->getRecentTransactions(10);

        return view('admin/dashboard', [
            'title'  => 'Dashboard Admin - TIKETIN',
            'stats'  => $stats,
            'recent' => $recent,
        ]);
    }

    public function customer()
    {
        if (session()->get('role_name') !== 'Customer') {
            return redirect()->to('/dashboard');
        }

        $userId = session()->get('user_id');
        $reportService = \Config\Services::reportservice();
        $bookingService = \Config\Services::bookingservice();

        return view('customer/dashboard', [
            'title'    => 'Dashboard Pelanggan - TIKETIN',
            'bookings' => $bookingService->getBookingsByUser($userId),
            'stats'    => $reportService->getCustomerStats($userId),
        ]);
    }

    public function organizer()
    {
        if (!in_array(session()->get('role_name'), ['Event Organizer', 'Super Admin'], true)) {
            return redirect()->to('/dashboard');
        }

        $organizerId = session()->get('user_id');
        $reportService = \Config\Services::reportservice();
        $summary = $reportService->getOrganizerSummary($organizerId);

        return view('organizer/dashboard', [
            'title'  => 'Dashboard Organizer - TIKETIN',
            'events' => $summary['events'],
            'stats'  => $summary['stats'],
        ]);
    }

    public function officer()
    {
        if (!in_array(session()->get('role_name'), ['Ticket Officer', 'Super Admin', 'Event Organizer'], true)) {
            return redirect()->to('/dashboard');
        }

        $reportService = \Config\Services::reportservice();

        return view('officer/dashboard', [
            'title' => 'Dashboard Petugas - TIKETIN',
            'stats' => $reportService->getOfficerStats(),
        ]);
    }
}
