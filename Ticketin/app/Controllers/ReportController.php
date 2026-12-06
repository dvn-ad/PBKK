<?php

namespace App\Controllers;

use App\Models\UserModel;

class ReportController extends BaseController
{
    public function index()
    {
        if (session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/dashboard');
        }
        return view('reports/index', [
            'title' => 'Laporan - TIKETIN',
        ]);
    }

    public function sales()
    {
        if (session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/dashboard');
        }
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate   = $this->request->getGet('end_date') ?? date('Y-m-t');

        $reportService = \Config\Services::reportservice();
        $summary = $reportService->getSalesSummary($startDate, $endDate);
        $perEvent = $reportService->getSalesPerEvent($startDate, $endDate);
        $perCategory = $reportService->getSalesPerTicketCategory($startDate, $endDate);

        return view('reports/sales', [
            'title'      => 'Laporan Penjualan - TIKETIN',
            'startDate'  => $startDate,
            'endDate'    => $endDate,
            'summary'    => $summary,
            'perEvent'   => $perEvent,
            'perCategory'=> $perCategory,
        ]);
    }

    public function attendees(int $eventId = 0)
    {
        if (session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/dashboard');
        }
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate   = $this->request->getGet('end_date') ?? date('Y-m-t');
        $eventId   = (int) ($this->request->getGet('event_id') ?? $eventId);

        $reportService = \Config\Services::reportservice();
        $attendees = $reportService->getAttendeeList($eventId, $startDate, $endDate);

        $eventModel = new \App\Models\EventModel();
        $events = $eventModel->orderBy('event_date', 'DESC')->findAll();

        return view('reports/attendees', [
            'title'      => 'Daftar Peserta - TIKETIN',
            'startDate'  => $startDate,
            'endDate'    => $endDate,
            'attendees'  => $attendees,
            'eventId'    => $eventId,
            'events'     => $events,
        ]);
    }

    public function attendance()
    {
        if (session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/dashboard');
        }
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate   = $this->request->getGet('end_date') ?? date('Y-m-t');

        $reportService = \Config\Services::reportservice();
        $attendance = $reportService->getAttendanceReport($startDate, $endDate);

        return view('reports/attendance', [
            'title'      => 'Laporan Kehadiran - TIKETIN',
            'startDate'  => $startDate,
            'endDate'    => $endDate,
            'attendance' => $attendance,
        ]);
    }
}
