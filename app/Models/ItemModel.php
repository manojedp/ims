<?php

namespace App\Models;

use CodeIgniter\Model;

class ItemModel extends Model
{
    protected $table = 'items';
    protected $primaryKey = 'item_id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['item_name', 'item_code', 'unit', 'rate', 'description', 'is_active', 'created_by', 'updated_by'];
}
