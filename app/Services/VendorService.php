<?php

namespace App\Services;

use App\Models\VendorModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\Session\Session;

class VendorService
{
    public function __construct(
        private readonly VendorModel $vendorModel = new VendorModel(),
        private readonly ActivityLogService $activityLogService = new ActivityLogService(),
        private readonly AuditLogService $auditLogService = new AuditLogService(),
    ) {
    }

    public function list(): array
    {
        return $this->vendorModel->orderBy('vendor_id', 'ASC')->findAll();
    }

    public function save(array $payload, IncomingRequest $request, Session $session): array
    {
        $vendorId = (int) ($payload['vendor_id'] ?? 0);
        $vendorName = trim((string) ($payload['vendor_name'] ?? ''));
        $vendorCode = trim((string) ($payload['vendor_code'] ?? ''));
        $contactPerson = trim((string) ($payload['contact_person'] ?? ''));
        $mobile = trim((string) ($payload['mobile'] ?? ''));
        $email = trim((string) ($payload['email'] ?? ''));
        $address = trim((string) ($payload['address'] ?? ''));
        $gstNo = trim((string) ($payload['gst_no'] ?? ''));
        $isActive = isset($payload['is_active']) && (string) $payload['is_active'] === '1' ? 1 : 0;

        if ($vendorName === '') {
            return ['success' => false, 'message' => 'Vendor name is required.'];
        }

        $duplicate = $this->vendorModel->where('vendor_code', $vendorCode)
            ->where('vendor_id !=', $vendorId)
            ->first();

        if ($duplicate !== null) {
            return ['success' => false, 'message' => 'Vendor code must be unique.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $data = [
            'vendor_name' => $vendorName,
            'vendor_code' => $vendorCode === '' ? null : $vendorCode,
            'contact_person' => $contactPerson === '' ? null : $contactPerson,
            'mobile' => $mobile === '' ? null : $mobile,
            'email' => $email === '' ? null : $email,
            'address' => $address === '' ? null : $address,
            'gst_no' => $gstNo === '' ? null : $gstNo,
            'is_active' => $isActive,
            'updated_by' => $userId,
        ];

        if ($vendorId > 0) {
            $oldData = $this->vendorModel->find($vendorId);
            $this->vendorModel->db->transStart();
            $this->vendorModel->update($vendorId, $data);
            $this->vendorModel->db->transComplete();

            if (! $this->vendorModel->db->transStatus()) {
                return ['success' => false, 'message' => 'Unable to update vendor.'];
            }

            $this->activityLogService->record('Updated vendor', 'vendor', $vendorId, $userId, $request);
            $this->auditLogService->record('vendors', $vendorId, 'UPDATE', $oldData, $this->vendorModel->find($vendorId), $userId, $request);

            return ['success' => true, 'message' => 'Vendor updated successfully.', 'vendor_id' => $vendorId];
        }

        $data['created_by'] = $userId;
        $this->vendorModel->db->transStart();
        $vendorId = (int) $this->vendorModel->insert($data);
        $this->vendorModel->db->transComplete();

        if (! $this->vendorModel->db->transStatus() || $vendorId <= 0) {
            return ['success' => false, 'message' => 'Unable to create vendor.'];
        }

        $newData = $this->vendorModel->find($vendorId);
        $this->activityLogService->record('Created vendor', 'vendor', $vendorId, $userId, $request);
        $this->auditLogService->record('vendors', $vendorId, 'INSERT', null, $newData, $userId, $request);

        return ['success' => true, 'message' => 'Vendor created successfully.', 'vendor_id' => $vendorId];
    }

    public function delete(int $vendorId, IncomingRequest $request, Session $session): array
    {
        if ($vendorId <= 0) {
            return ['success' => false, 'message' => 'Vendor id is required.'];
        }

        $vendor = $this->vendorModel->find($vendorId);

        if ($vendor === null) {
            return ['success' => false, 'message' => 'Vendor not found.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $this->vendorModel->db->transStart();
        $this->vendorModel->delete($vendorId);
        $this->vendorModel->db->transComplete();

        if (! $this->vendorModel->db->transStatus()) {
            return ['success' => false, 'message' => 'Unable to delete vendor.'];
        }

        $this->activityLogService->record('Deleted vendor', 'vendor', $vendorId, $userId, $request);
        $this->auditLogService->record('vendors', $vendorId, 'DELETE', $vendor, null, $userId, $request);

        return ['success' => true, 'message' => 'Vendor deleted successfully.'];
    }
}
