<?php

namespace App\Models;

use CodeIgniter\Model;

class PriorityModel extends Model
{
    protected $table = 'priorities';
    protected $primaryKey = 'priority_id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['priority_name', 'priority_code', 'sla_minutes', 'color_code', 'is_active', 'created_by', 'updated_by'];
}
