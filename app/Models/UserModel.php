<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'user_id';

    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'employee_no',
        'username',
        'password_hash',
        'full_name',
        'email',
        'mobile',
        'role_id',
        'is_locked',
        'failed_attempt',
        'last_login',
        'is_active',
        'created_by',
        'created_on',
        'updated_by',
        'updated_on'
    ];

    protected $useTimestamps = false;

    public function getUserByUsername(string $username): ?array
    {
        return $this->where('username', $username)->first();
    }
}