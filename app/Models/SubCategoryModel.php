<?php

namespace App\Models;

use CodeIgniter\Model;

class SubCategoryModel extends Model
{
    protected $table = 'sub_categories';
    protected $primaryKey = 'sub_category_id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['category_id', 'sub_category_name', 'sub_category_code', 'description', 'is_active', 'created_by', 'updated_by'];
}
