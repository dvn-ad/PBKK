<?php

namespace App\Models;

use CodeIgniter\Model;

class EventOfficerModel extends Model
{
    protected $table = 'event_officers';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['event_id', 'officer_id', 'assigned_at', 'created_at'];
    protected $useTimestamps = true;

    public function getOfficersByEvent($eventId)
    {
        return $this->where('event_id', $eventId)->findAll();
    }

    public function getEventsByOfficer($officerId)
    {
        return $this->builder()
            ->select('event_officers.*, events.event_name, events.event_date')
            ->join('events', 'events.id = event_officers.event_id', 'left')
            ->where('event_officers.officer_id', $officerId)
            ->get()
            ->getResultArray();
    }

    public function isAssigned($officerId, $eventId)
    {
        return $this->where('officer_id', $officerId)
            ->where('event_id', $eventId)
            ->first() !== null;
    }
}
