<?php

namespace App\Models;

use CodeIgniter\Model;

class LoginHistoryModel extends Model
{
    protected $table = 'login_history';
    protected $primaryKey = 'login_id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'user_id', 'login_time', 'logout_time', 'ip_address', 'browser', 'login_status', 'remarks',
    ];

    public function recordAttempt(?int $userId, string $status, ?string $remarks, string $ipAddress, string $userAgent): bool
    {
        $inserted = $this->insert([
            'user_id' => $userId,
            'login_time' => date('Y-m-d H:i:s'),
            'ip_address' => $ipAddress,
            'browser' => substr($userAgent, 0, 255),
            'login_status' => $status,
            'remarks' => $remarks,
        ]);

        return $inserted !== false;
    }

    public function closeActiveSession(int $userId, ?string $logoutTime = null): int
    {
        return $this->where('user_id', $userId)
            ->where('login_status', 'SUCCESS')
            ->where('logout_time', null)
            ->orderBy('login_id', 'DESC')
            ->set('logout_time', $logoutTime ?? date('Y-m-d H:i:s'))
            ->update();
    }
}
