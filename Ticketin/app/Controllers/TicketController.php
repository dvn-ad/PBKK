<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\TicketCategoryModel;

class TicketController extends BaseController
{
    public function index(int $eventId)
    {
        $this->requireRole(['Super Admin', 'Event Organizer']);
        $eventModel = new EventModel();
        $event = $eventModel->find($eventId);
        if (!$event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if (session()->get('role_name') !== 'Super Admin' && $event['organizer_id'] != session()->get('user_id')) {
            return redirect()->to('/admin/events')->with('error', 'Bukan acara Anda.');
        }

        $ticketModel = new TicketCategoryModel();
        $tickets = $ticketModel->where('event_id', $eventId)->findAll();

        return view('admin/tickets', [
            'title' => 'Kelola Tiket - ' . $event['event_name'],
            'event' => $event,
            'tickets' => $tickets,
        ]);
    }

    public function store(int $eventId)
    {
        $this->requireRole(['Super Admin', 'Event Organizer']);
        $eventModel = new EventModel();
        $event = $eventModel->find($eventId);
        if (!$event || (session()->get('role_name') !== 'Super Admin' && $event['organizer_id'] != session()->get('user_id'))) {
            return redirect()->to('/admin/events')->with('error', 'Bukan acara Anda.');
        }

        $validation = $this->validate([
            'ticket_name'   => 'required|max_length[100]',
            'price'         => 'required|decimal',
            'quota'         => 'required|integer|greater_than_equal_to[0]',
            'max_per_order' => 'required|integer|greater_than[0]',
            'sale_start'    => 'permit_empty|valid_date',
            'sale_end'      => 'permit_empty|valid_date',
            'status'        => 'required|in_list[active,inactive]',
        ]);
        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $ticketModel = new TicketCategoryModel();
        $ticketModel->insert([
            'event_id'      => $eventId,
            'ticket_name'   => $this->request->getPost('ticket_name'),
            'price'         => $this->request->getPost('price'),
            'quota'         => $this->request->getPost('quota'),
            'reserved_qty'  => 0,
            'sold_qty'      => 0,
            'max_per_order' => $this->request->getPost('max_per_order'),
            'sale_start'    => $this->request->getPost('sale_start') ?: null,
            'sale_end'      => $this->request->getPost('sale_end') ?: null,
            'status'        => $this->request->getPost('status'),
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to("/admin/events/{$eventId}/tickets")->with('success', 'Kategori tiket ditambahkan.');
    }

    public function update(int $id)
    {
        $this->requireRole(['Super Admin', 'Event Organizer']);
        $ticketModel = new TicketCategoryModel();
        $ticket = $ticketModel->find($id);
        if (!$ticket) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $eventModel = new EventModel();
        $event = $eventModel->find($ticket['event_id']);
        if (session()->get('role_name') !== 'Super Admin' && $event['organizer_id'] != session()->get('user_id')) {
            return redirect()->to('/admin/events')->with('error', 'Bukan acara Anda.');
        }

        $validation = $this->validate([
            'ticket_name'   => 'required|max_length[100]',
            'price'         => 'required|decimal',
            'quota'         => 'required|integer|greater_than_equal_to[0]',
            'max_per_order' => 'required|integer|greater_than[0]',
            'status'        => 'required|in_list[active,inactive]',
        ]);
        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updated = $ticketModel->update($id, [
            'event_id'      => $ticket['event_id'],
            'ticket_name'   => $this->request->getPost('ticket_name'),
            'price'         => $this->request->getPost('price'),
            'quota'         => $this->request->getPost('quota'),
            'max_per_order' => $this->request->getPost('max_per_order'),
            'sale_start'    => $this->request->getPost('sale_start') ?: null,
            'sale_end'      => $this->request->getPost('sale_end') ?: null,
            'status'        => $this->request->getPost('status'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);
        if (!$updated) {
            return redirect()->back()->withInput()->with('errors', $ticketModel->errors());
        }

        return redirect()->to("/admin/events/{$ticket['event_id']}/tickets")->with('success', 'Kategori tiket diperbarui.');
    }

    public function delete(int $id)
    {
        $this->requireRole(['Super Admin', 'Event Organizer']);
        $ticketModel = new TicketCategoryModel();
        $ticket = $ticketModel->find($id);
        $eventId = $ticket ? $ticket['event_id'] : 0;
        $ticketModel->delete($id);
        return redirect()->to("/admin/events/{$eventId}/tickets")->with('success', 'Kategori tiket dihapus.');
    }

    protected function requireRole(array $allowed)
    {
        if (!session()->get('isLoggedIn') || !in_array(session()->get('role_name'), $allowed, true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Akses ditolak.');
        }
    }
}
