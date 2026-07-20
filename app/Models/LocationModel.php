<?php

namespace App\Models;

use CodeIgniter\Model;

class LocationModel extends Model
{
    protected $table = 'locations';
    protected $primaryKey = 'location_id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['location_name', 'location_code', 'address', 'is_active', 'created_by', 'updated_by'];
}
