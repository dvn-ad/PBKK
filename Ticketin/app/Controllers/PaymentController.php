<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\ETicketModel;
use App\Models\PaymentModel;

class PaymentController extends BaseController
{
    public function create(string $bookingCode)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $bookingModel = new BookingModel();
        $booking = $bookingModel->getWithDetails($bookingCode);
        if (!$booking) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $b = $booking[0];
        if ($b['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/bookings')->with('error', 'Bukan booking Anda.');
        }

        $paymentModel = new PaymentModel();
        $payment = $paymentModel->where('booking_id', $b['id'])->orderBy('created_at', 'DESC')->first();

        return view('payments/create', [
            'title' => 'Pembayaran - TIKETIN',
            'booking' => $b,
            'payment' => $payment,
        ]);
    }

    public function store()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $validation = $this->validate([
            'booking_code'    => 'required',
            'payment_method'  => 'required|in_list[va,qris,ewallet,transfer,manual]',
            'amount'          => 'required|decimal|greater_than[0]',
        ]);
        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $bookingModel = new BookingModel();
        $booking = $bookingModel->getWithDetails($this->request->getPost('booking_code'));
        if (!$booking) {
            return redirect()->back()->with('error', 'Booking tidak ditemukan.');
        }
        $b = $booking[0];
        if ($b['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/bookings')->with('error', 'Bukan booking Anda.');
        }
        if ($b['status'] !== 'Pending') {
            return redirect()->to('/customer/bookings/' . $b['booking_code'])->with('error', 'Booking ini tidak menunggu pembayaran.');
        }
        if ($b['expired_at'] && strtotime($b['expired_at']) < time()) {
            \Config\Services::bookingservice()->releaseBookingStock($b['id'], 'Expired');
            return redirect()->to('/customer/bookings/' . $b['booking_code'])->with('error', 'Batas waktu pembayaran telah lewat. Silakan pesan ulang.');
        }

        $paymentModel = new PaymentModel();
        $ref = 'PAY' . strtoupper(bin2hex(random_bytes(8)));
        $paymentModel->insert([
            'booking_id'        => $b['id'],
            'payment_reference' => $ref,
            'payment_method'    => $this->request->getPost('payment_method'),
            // Nominal selalu mengikuti total booking, bukan input pengguna.
            'amount'            => $b['total_amount'],
            'payment_status'    => 'Pending',
            'created_at'        => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/customer/payment/' . $b['booking_code'])
            ->with('success', 'Pembayaran diajukan. Menunggu verifikasi admin.');
    }

    /**
     * Verifikasi pembayaran manual oleh Super Admin.
     */
    public function verify(int $paymentId)
    {
        if (session()->get('role_name') !== 'Super Admin') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Akses ditolak.');
        }

        $result = \Config\Services::paymentservice()->markPaidManually($paymentId, (int) session()->get('user_id'));

        if ($result['status'] === 'ok') {
            return redirect()->to('/admin/payments')->with('success', 'Pembayaran terverifikasi. E-ticket telah diterbitkan.');
        }

        return redirect()->to('/admin/payments')->with('error', 'Gagal memverifikasi pembayaran: ' . ($result['reason'] ?? 'unknown'));
    }

    // ---------- Admin: list payments ----------
    public function adminIndex()
    {
        if (session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/dashboard');
        }
        $paymentModel = new PaymentModel();
        $db = \Config\Database::connect();
        $payments = $db->table('payments')
            ->select('payments.*, bookings.booking_code, bookings.status as booking_status, users.name as user_name, events.event_name')
            ->join('bookings', 'bookings.id = payments.booking_id', 'left')
            ->join('users', 'users.id = bookings.user_id', 'left')
            ->join('events', 'events.id = bookings.event_id', 'left')
            ->orderBy('payments.created_at', 'DESC')
            ->get()->getResultArray();

        return view('admin/payments', [
            'title' => 'Data Pembayaran - TIKETIN',
            'payments' => $payments,
        ]);
    }

    // ---------- Webhook from payment gateway ----------
    public function webhook()
    {
        $data = $this->request->getJSON(true);
        if (!$data) {
            $data = $this->request->getPost();
        }

        $paymentService = \Config\Services::paymentservice();
        $result = $paymentService->processCallback($data);

        return $this->response->setJSON($result);
    }
}
