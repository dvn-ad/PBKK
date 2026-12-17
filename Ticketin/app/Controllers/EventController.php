<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;
use Config\Services;

class EventController extends BaseController
{
    // ---------- Public ----------
    public function index()
    {
        $eventModel = new EventModel();
        $ticketModel = new \App\Models\TicketCategoryModel();
        $keyword = trim((string) ($this->request->getGet('q') ?? ''));
        $events = $eventModel->getPublished($keyword !== '' ? $keyword : null);
        foreach ($events as &$event) {
            $event['ticket_categories'] = $ticketModel->getByEvent($event['id']);
        }
        return view('events/index', [
            'title' => 'Daftar Acara - TIKETIN',
            'events' => $events,
            'keyword' => $keyword,
        ]);
    }

    public function show(string $slug)
    {
        $eventModel = new EventModel();
        $ticketModel = new \App\Models\TicketCategoryModel();
        $event = $eventModel->where('slug', $slug)->where('status', 'published')->first();
        if (!$event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Acara tidak ditemukan.');
        }
        $details = $eventModel->getWithDetails($event['id']);
        if (!empty($details)) {
            $event = $details[0];
        }
        $event['ticket_categories'] = $ticketModel->getByEvent($event['id']);
        return view('events/detail', [
            'title' => $event['event_name'] . ' - TIKETIN',
            'event' => $event,
        ]);
    }

    // ---------- Admin / Organizer CRUD ----------
    public function adminIndex()
    {
        $this->requireRole(['Super Admin', 'Event Organizer']);
        $role = session()->get('role_name');
        $userId = session()->get('user_id');
        $eventModel = new EventModel();
        if ($role === 'Super Admin') {
            $events = $eventModel->getWithDetails();
        } else {
            $events = $eventModel->getByOrganizer($userId);
        }
        return view('admin/events', [
            'title' => 'Kelola Acara - TIKETIN',
            'events' => $events,
        ]);
    }

    public function create()
    {
        $this->requireRole(['Super Admin', 'Event Organizer']);
        $catModel = new EventCategoryModel();
        return view('admin/event_form', [
            'title' => 'Tambah Acara - TIKETIN',
            'categories' => $catModel->findAll(),
            'event' => null,
        ]);
    }

    public function store()
    {
        $this->requireRole(['Super Admin', 'Event Organizer']);
        $validation = $this->validate([
            'event_name'  => 'required|max_length[200]',
            'category_id' => 'required|integer',
            'event_date'  => 'required|valid_date',
            'start_time'  => 'required',
            'venue'       => 'required|max_length[200]',
            'status'      => 'required|in_list[draft,published,archived]',
        ]);
        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $slug = url_title($this->request->getPost('event_name'), '-', true);
        $poster = $this->storePoster();

        $eventModel = new EventModel();
        $eventModel->insert([
            'organizer_id'  => session()->get('role_name') === 'Super Admin'
                ? ($this->request->getPost('organizer_id') ?: session()->get('user_id'))
                : session()->get('user_id'),
            'category_id'   => $this->request->getPost('category_id'),
            'event_name'    => $this->request->getPost('event_name'),
            'slug'          => $slug,
            'description'   => $this->request->getPost('description'),
            'poster'        => $poster,
            'event_date'    => $this->request->getPost('event_date'),
            'start_time'    => $this->request->getPost('start_time'),
            'end_time'      => $this->request->getPost('end_time'),
            'venue'         => $this->request->getPost('venue'),
            'address'       => $this->request->getPost('address'),
            'status'        => $this->request->getPost('status'),
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/events')->with('success', 'Acara berhasil disimpan.');
    }

    public function edit(int $id)
    {
        $this->requireRole(['Super Admin', 'Event Organizer']);
        $eventModel = new EventModel();
        $event = $eventModel->find($id);
        if (!$event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if (session()->get('role_name') !== 'Super Admin' && $event['organizer_id'] != session()->get('user_id')) {
            return redirect()->to('/admin/events')->with('error', 'Bukan acara Anda.');
        }
        $catModel = new EventCategoryModel();
        return view('admin/event_form', [
            'title' => 'Edit Acara - TIKETIN',
            'categories' => $catModel->findAll(),
            'event' => $event,
        ]);
    }

    public function update(int $id)
    {
        $this->requireRole(['Super Admin', 'Event Organizer']);
        $eventModel = new EventModel();
        $event = $eventModel->find($id);
        if (!$event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if (session()->get('role_name') !== 'Super Admin' && $event['organizer_id'] != session()->get('user_id')) {
            return redirect()->to('/admin/events')->with('error', 'Bukan acara Anda.');
        }

        $validation = $this->validate([
            'event_name'  => 'required|max_length[200]',
            'category_id' => 'required|integer',
            'event_date'  => 'required|valid_date',
            'start_time'  => 'required',
            'venue'       => 'required|max_length[200]',
            'status'      => 'required|in_list[draft,published,archived]',
        ]);
        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $slug = url_title($this->request->getPost('event_name'), '-', true);
        $poster = $event['poster'];
        $newPoster = $this->storePoster();
        if ($newPoster !== null) {
            $poster = $newPoster;
        }

        $updated = $eventModel->update($id, [
            'id'            => $id,
            'category_id'   => $this->request->getPost('category_id'),
            'event_name'    => $this->request->getPost('event_name'),
            'slug'          => $slug,
            'description'   => $this->request->getPost('description'),
            'poster'        => $poster,
            'event_date'    => $this->request->getPost('event_date'),
            'start_time'    => $this->request->getPost('start_time'),
            'end_time'      => $this->request->getPost('end_time'),
            'venue'         => $this->request->getPost('venue'),
            'address'       => $this->request->getPost('address'),
            'status'        => $this->request->getPost('status'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        if (!$updated) {
            return redirect()->back()->withInput()->with('errors', $eventModel->errors());
        }

        return redirect()->to('/admin/events')->with('success', 'Acara diperbarui.');
    }

    public function delete(int $id)
    {
        $this->requireRole(['Super Admin', 'Event Organizer']);
        $eventModel = new EventModel();
        $event = $eventModel->find($id);
        if (!$event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if (session()->get('role_name') !== 'Super Admin' && $event['organizer_id'] != session()->get('user_id')) {
            return redirect()->to('/admin/events')->with('error', 'Bukan acara Anda.');
        }
        if (!$eventModel->delete($id)) {
            return redirect()->to('/admin/events')->with('error', 'Gagal menghapus acara.');
        }
        return redirect()->to('/admin/events')->with('success', 'Acara dihapus.');
    }

    /**
     * Simpan poster acara ke public/uploads/posters dengan nama acak.
     * Mengembalikan path relatif terhadap public/, atau null bila tidak ada file.
     */
    protected function storePoster(): ?string
    {
        $posterFile = $this->request->getFile('poster');
        if (!$posterFile || !$posterFile->isValid() || $posterFile->hasMoved()) {
            return null;
        }

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        $mime = $posterFile->getMimeType();
        if (!isset($allowed[$mime]) || $posterFile->getSize() > 2 * 1024 * 1024) {
            return null;
        }

        $dir = FCPATH . 'uploads/posters';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
        $posterFile->move($dir, $name);

        return 'uploads/posters/' . $name;
    }

    protected function requireRole(array $allowed)
    {
        $role = session()->get('role_name');
        if (!session()->get('isLoggedIn') || !in_array($role, $allowed, true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Akses ditolak.');
        }
    }
}
