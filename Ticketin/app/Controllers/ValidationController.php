<?php

namespace App\Controllers;

use App\Models\CheckInModel;
use App\Models\ETicketModel;
use App\Models\UserModel;

class ValidationController extends BaseController
{
    public function dashboard()
    {
        $this->requireRole(['Super Admin', 'Event Organizer', 'Ticket Officer']);
        return view('officer/dashboard', [
            'title' => 'Validasi Tiket - TIKETIN',
        ]);
    }

    public function validatePage()
    {
        $this->requireRole(['Super Admin', 'Event Organizer', 'Ticket Officer']);
        return view('officer/validate', [
            'title' => 'Validasi Kode Tiket - TIKETIN',
        ]);
    }

    public function verify()
    {
        $this->requireRole(['Super Admin', 'Event Organizer', 'Ticket Officer']);
        $ticketCode = strtoupper(trim((string) $this->request->getPost('ticket_code')));
        $officerId  = (int) session()->get('user_id');

        if ($ticketCode === '') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Kode tiket tidak boleh kosong.']);
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Kunci baris tiket agar dua petugas tidak bisa memvalidasi bersamaan.
            $ticket = $db->query(
                'SELECT * FROM e_tickets WHERE ticket_code = ? AND deleted_at IS NULL FOR UPDATE',
                [$ticketCode]
            )->getRowArray();

            if (!$ticket) {
                $db->transRollback();
                return $this->response->setJSON(['status' => 'error', 'message' => 'Tiket tidak valid.']);
            }

            if ($ticket['status'] === 'Used') {
                $db->transRollback();
                return $this->response->setJSON([
                    'status'      => 'rejected',
                    'message'     => 'Tiket sudah digunakan sebelumnya.',
                    'ticket_code' => $ticket['ticket_code'],
                ]);
            }

            if ($ticket['status'] !== 'Valid') {
                $db->transRollback();
                return $this->response->setJSON([
                    'status'      => 'rejected',
                    'message'     => 'Status tiket tidak valid untuk check-in.',
                    'ticket_code' => $ticket['ticket_code'],
                ]);
            }

            // Pastikan booking sudah dibayar.
            $paid = $db->query(
                'SELECT bookings.status FROM bookings
                 JOIN booking_items ON booking_items.booking_id = bookings.id
                 WHERE booking_items.id = ?',
                [$ticket['booking_item_id']]
            )->getRowArray();

            if (!$paid || $paid['status'] !== 'Paid') {
                $db->transRollback();
                return $this->response->setJSON([
                    'status'      => 'rejected',
                    'message'     => 'Pembayaran tiket belum terverifikasi.',
                    'ticket_code' => $ticket['ticket_code'],
                ]);
            }

            $db->table('e_tickets')->where('id', $ticket['id'])->update([
                'status'     => 'Used',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $db->table('check_ins')->insert([
                'e_ticket_id' => $ticket['id'],
                'officer_id'  => $officerId,
                'checkin_time'=> date('Y-m-d H:i:s'),
                'status'      => 'checked_in',
                'created_at'  => date('Y-m-d H:i:s'),
            ]);

            $db->transCommit();

            return $this->response->setJSON([
                'status'      => 'success',
                'message'     => 'Check-in berhasil.',
                'ticket_code' => $ticket['ticket_code'],
                'attendee'    => $ticket['attendee_name'],
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Check-in gagal: ' . $e->getMessage());

            return $this->response->setJSON([
                'status'      => 'rejected',
                'message'     => 'Tiket sudah check-in atau terjadi kesalahan.',
                'ticket_code' => $ticketCode,
            ]);
        }
    }

    public function history()
    {
        $this->requireRole(['Super Admin', 'Event Organizer', 'Ticket Officer']);
        $db = \Config\Database::connect();
        $checkIns = $db->table('check_ins')
            ->select('check_ins.*, e_tickets.ticket_code, e_tickets.attendee_name, events.event_name, users.name as officer_name')
            ->join('e_tickets', 'e_tickets.id = check_ins.e_ticket_id', 'left')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id', 'left')
            ->join('bookings', 'bookings.id = booking_items.booking_id', 'left')
            ->join('events', 'events.id = bookings.event_id', 'left')
            ->join('users', 'users.id = check_ins.officer_id', 'left')
            ->orderBy('check_ins.checkin_time', 'DESC')
            ->get()->getResultArray();

        return view('officer/history', [
            'title' => 'Riwayat Check-in - TIKETIN',
            'check_ins' => $checkIns,
        ]);
    }

    protected function requireRole(array $allowed)
    {
        if (!session()->get('isLoggedIn') || !in_array(session()->get('role_name'), $allowed, true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Akses ditolak.');
        }
    }
}
