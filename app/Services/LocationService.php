<?php

namespace App\Services;

use App\Models\LocationModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\Session\Session;

class LocationService
{
    public function __construct(
        private readonly LocationModel $locationModel = new LocationModel(),
        private readonly ActivityLogService $activityLogService = new ActivityLogService(),
        private readonly AuditLogService $auditLogService = new AuditLogService(),
    ) {
    }

    public function list(): array
    {
        return $this->locationModel->orderBy('location_id', 'ASC')->findAll();
    }

    public function save(array $payload, IncomingRequest $request, Session $session): array
    {
        $locationId = (int) ($payload['location_id'] ?? 0);
        $locationName = trim((string) ($payload['location_name'] ?? ''));
        $locationCode = trim((string) ($payload['location_code'] ?? ''));
        $address = trim((string) ($payload['address'] ?? ''));
        $isActive = isset($payload['is_active']) && (string) $payload['is_active'] === '1' ? 1 : 0;

        if ($locationName === '') {
            return ['success' => false, 'message' => 'Location name is required.'];
        }

        $duplicate = $this->locationModel->where('location_code', $locationCode)
            ->where('location_id !=', $locationId)
            ->first();

        if ($duplicate !== null) {
            return ['success' => false, 'message' => 'Location code must be unique.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $data = [
            'location_name' => $locationName,
            'location_code' => $locationCode === '' ? null : $locationCode,
            'address' => $address === '' ? null : $address,
            'is_active' => $isActive,
            'updated_by' => $userId,
        ];

        if ($locationId > 0) {
            $oldData = $this->locationModel->find($locationId);
            $this->locationModel->db->transStart();
            $this->locationModel->update($locationId, $data);
            $this->locationModel->db->transComplete();

            if (! $this->locationModel->db->transStatus()) {
                return ['success' => false, 'message' => 'Unable to update location.'];
            }

            $this->activityLogService->record('Updated location', 'location', $locationId, $userId, $request);
            $this->auditLogService->record('locations', $locationId, 'UPDATE', $oldData, $this->locationModel->find($locationId), $userId, $request);

            return ['success' => true, 'message' => 'Location updated successfully.', 'location_id' => $locationId];
        }

        $data['created_by'] = $userId;
        $this->locationModel->db->transStart();
        $locationId = (int) $this->locationModel->insert($data);
        $this->locationModel->db->transComplete();

        if (! $this->locationModel->db->transStatus() || $locationId <= 0) {
            return ['success' => false, 'message' => 'Unable to create location.'];
        }

        $newData = $this->locationModel->find($locationId);
        $this->activityLogService->record('Created location', 'location', $locationId, $userId, $request);
        $this->auditLogService->record('locations', $locationId, 'INSERT', null, $newData, $userId, $request);

        return ['success' => true, 'message' => 'Location created successfully.', 'location_id' => $locationId];
    }

    public function delete(int $locationId, IncomingRequest $request, Session $session): array
    {
        if ($locationId <= 0) {
            return ['success' => false, 'message' => 'Location id is required.'];
        }

        $location = $this->locationModel->find($locationId);

        if ($location === null) {
            return ['success' => false, 'message' => 'Location not found.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $this->locationModel->db->transStart();
        $this->locationModel->delete($locationId);
        $this->locationModel->db->transComplete();

        if (! $this->locationModel->db->transStatus()) {
            return ['success' => false, 'message' => 'Unable to delete location.'];
        }

        $this->activityLogService->record('Deleted location', 'location', $locationId, $userId, $request);
        $this->auditLogService->record('locations', $locationId, 'DELETE', $location, null, $userId, $request);

        return ['success' => true, 'message' => 'Location deleted successfully.'];
    }
}
