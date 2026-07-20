<?php

namespace App\Models;

use CodeIgniter\Model;

class DesignationModel extends Model
{
    protected $table = 'designations';
    protected $primaryKey = 'designation_id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['designation_name', 'designation_code', 'description', 'is_active', 'created_by', 'updated_by'];
}
