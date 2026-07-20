<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditLogModel extends Model
{
    protected $table = 'audit_logs';
    protected $primaryKey = 'audit_id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'table_name', 'record_id', 'action', 'old_data', 'new_data', 'changed_by', 'ip_address', 'user_agent',
    ];
}
