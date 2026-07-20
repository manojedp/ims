<?php

namespace App\Models;

use CodeIgniter\Model;

class VendorModel extends Model
{
    protected $table = 'vendors';
    protected $primaryKey = 'vendor_id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['vendor_name', 'vendor_code', 'contact_person', 'mobile', 'email', 'address', 'gst_no', 'is_active', 'created_by', 'updated_by'];
}
