<?php

namespace App\Services;

use App\Models\ActivityLogModel;
use CodeIgniter\HTTP\IncomingRequest;

class ActivityLogService
{
    public function __construct(private readonly ActivityLogModel $activityLogModel = new ActivityLogModel())
    {
    }

    public function record(
        string $activity,
        string $module,
        ?int $referenceId,
        ?int $userId,
        IncomingRequest $request,
    ): void {
        $this->activityLogModel->insert([
            'user_id' => $userId,
            'activity' => $activity,
            'module' => $module,
            'reference_id' => $referenceId,
            'ip_address' => $request->getIPAddress(),
            'user_agent' => substr((string) $request->getUserAgent(), 0, 255),
        ]);
    }
}
