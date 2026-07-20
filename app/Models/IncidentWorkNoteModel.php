<?php

namespace App\Models;

use CodeIgniter\Model;

class IncidentWorkNoteModel extends Model
{
    protected $table = 'incident_work_notes';
    protected $primaryKey = 'work_note_id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['incident_id', 'user_id', 'work_note', 'work_date', 'is_internal'];
}
