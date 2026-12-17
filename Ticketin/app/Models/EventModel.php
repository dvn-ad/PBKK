<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table = 'events';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields = [
        'organizer_id', 'category_id', 'event_name', 'slug', 'description',
        'poster', 'event_date', 'start_time', 'end_time', 'venue', 'address', 'status',
        'created_at', 'updated_at',
    ];
    protected $useTimestamps = true;

    protected $validationRules = [
        'id'          => 'permit_empty|is_natural_no_zero',
        'event_name'  => 'required|max_length[200]',
        'slug'        => 'required|max_length[200]|is_unique[events.slug,id,{id}]',
        'category_id' => 'required|integer',
        'event_date'  => 'required|valid_date',
        'start_time'  => 'required',
        'venue'       => 'required|max_length[200]',
        'status'      => 'required|in_list[draft,published,archived]',
    ];

    public function getPublished(?string $keyword = null)
    {
        $this->where('status', 'published');
        if ($keyword !== null && $keyword !== '') {
            $this->groupStart()
                ->like('event_name', $keyword)
                ->orLike('venue', $keyword)
                ->orLike('description', $keyword)
                ->groupEnd();
        }
        return $this->orderBy('event_date', 'ASC')
            ->findAll();
    }

    public function getByOrganizer($organizerId)
    {
        return $this->where('organizer_id', $organizerId)
            ->orderBy('event_date', 'DESC')
            ->findAll();
    }

    public function getWithDetails($eventId = null)
    {
        $builder = $this->builder()
            ->select('events.*, event_categories.category_name, users.name as organizer_name')
            ->join('event_categories', 'event_categories.id = events.category_id', 'left')
            ->join('users', 'users.id = events.organizer_id', 'left')
            ->where('events.deleted_at', null);
        if ($eventId !== null) {
            $builder->where('events.id', $eventId);
        }
        return $builder->get()->getResultArray();
    }
}
