<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'category_id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['category_name', 'category_code', 'description', 'is_active', 'created_by', 'updated_by'];
}
