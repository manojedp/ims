<?php

namespace App\Services;

use App\Models\AuditLogModel;
use CodeIgniter\HTTP\IncomingRequest;

class AuditLogService
{
    public function __construct(private readonly AuditLogModel $auditLogModel = new AuditLogModel())
    {
    }

    /**
     * @param array<string, mixed>|null $oldData
     * @param array<string, mixed>|null $newData
     */
    public function record(
        string $tableName,
        int $recordId,
        string $action,
        ?array $oldData,
        ?array $newData,
        ?int $userId,
        IncomingRequest $request,
    ): void {
        $this->auditLogModel->insert([
            'table_name' => $tableName,
            'record_id' => $recordId,
            'action' => $action,
            'old_data' => $oldData === null ? null : json_encode($oldData, JSON_THROW_ON_ERROR),
            'new_data' => $newData === null ? null : json_encode($newData, JSON_THROW_ON_ERROR),
            'changed_by' => $userId,
            'ip_address' => $request->getIPAddress(),
            'user_agent' => substr((string) $request->getUserAgent(), 0, 255),
        ]);
    }
}
