<?php

namespace App\Models;

use CodeIgniter\Model;

class CheckInModel extends Model
{
    protected $table = 'check_ins';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['e_ticket_id', 'officer_id', 'checkin_time', 'status', 'created_at'];
    protected $useTimestamps = true;

    public function getByTicket($eTicketId)
    {
        return $this->where('e_ticket_id', $eTicketId)->first();
    }
}
