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
        $data = $this->getSalesReportData();

        return view('reports/sales', array_merge([
            'title' => 'Laporan Penjualan - TIKETIN',
        ], $data));
    }

    public function salesPdf()
    {
        if (session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/dashboard');
        }
        $data = $this->getSalesReportData();
        $html = view('reports/sales_pdf', $data);

        $pdf = new \Dompdf\Dompdf();
        $pdf->loadHtml($html);
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        $filename = 'laporan_penjualan_' . $data['startDate'] . '_sd_' . $data['endDate'] . '.pdf';
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($pdf->output());
    }

    /**
     * Ambil data ringkasan dan rincian penjualan berdasarkan rentang tanggal.
     */
    private function getSalesReportData(): array
    {
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate   = $this->request->getGet('end_date') ?? date('Y-m-t');

        $reportService = \Config\Services::reportservice();
        return [
            'startDate'   => $startDate,
            'endDate'     => $endDate,
            'summary'     => $reportService->getSalesSummary($startDate, $endDate),
            'perEvent'    => $reportService->getSalesPerEvent($startDate, $endDate),
            'perCategory' => $reportService->getSalesPerTicketCategory($startDate, $endDate),
        ];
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
