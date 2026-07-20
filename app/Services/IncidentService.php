<?php

namespace App\Services;

use App\Models\IncidentModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\Session\Session;

class IncidentService
{
    public function __construct(
        private readonly IncidentModel $incidentModel = new IncidentModel(),
        private readonly ActivityLogService $activityLogService = new ActivityLogService(),
        private readonly AuditLogService $auditLogService = new AuditLogService(),
    ) {
    }

    public function list(): array
    {
        return $this->incidentModel->getList();
    }

    public function save(array $payload, IncomingRequest $request, Session $session): array
    {
        $incidentId = (int) ($payload['incident_id'] ?? 0);
        $incidentNo = trim((string) ($payload['incident_no'] ?? ''));
        $subject = trim((string) ($payload['subject'] ?? ''));
        $departmentId = (int) ($payload['department_id'] ?? 0);
        $locationId = (int) ($payload['location_id'] ?? 0);
        $categoryId = (int) ($payload['category_id'] ?? 0);
        $priorityId = (int) ($payload['priority_id'] ?? 0);
        $reportedBy = (int) ($payload['reported_by'] ?? 0);
        $description = trim((string) ($payload['description'] ?? ''));
        $status = strtoupper((string) ($payload['status'] ?? 'NEW'));
        $assignedTo = (int) ($payload['assigned_to'] ?? 0);
        $vendorId = isset($payload['vendor_id']) ? (int) $payload['vendor_id'] : null;
        $subCategoryId = isset($payload['sub_category_id']) && (int) $payload['sub_category_id'] > 0 ? (int) $payload['sub_category_id'] : null;
        $pendingReasonId = isset($payload['pending_reason_id']) && (int) $payload['pending_reason_id'] > 0 ? (int) $payload['pending_reason_id'] : null;
        $slaId = isset($payload['sla_id']) && (int) $payload['sla_id'] > 0 ? (int) $payload['sla_id'] : null;
        $responseDue = trim((string) ($payload['response_due'] ?? ''));
        $resolutionDue = trim((string) ($payload['resolution_due'] ?? ''));
        $closureRemark = trim((string) ($payload['closure_remark'] ?? ''));

        if ($subject === '' || $departmentId <= 0 || $locationId <= 0 || $categoryId <= 0 || $priorityId <= 0 || $reportedBy <= 0) {
            return ['success' => false, 'message' => 'Subject, department, location, category, priority, and reporter are required.'];
        }

        if ($incidentNo === '') {
            $incidentNo = 'INC-' . date('Ymd') . '-' . str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
        }

        $duplicate = $this->incidentModel->where('incident_no', $incidentNo)
            ->where('incident_id !=', $incidentId)
            ->first();

        if ($duplicate !== null) {
            return ['success' => false, 'message' => 'Incident number must be unique.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $data = [
            'incident_no' => $incidentNo,
            'incident_date' => $payload['incident_date'] ?? date('Y-m-d H:i:s'),
            'department_id' => $departmentId,
            'location_id' => $locationId,
            'category_id' => $categoryId,
            'sub_category_id' => $subCategoryId,
            'priority_id' => $priorityId,
            'vendor_id' => $vendorId,
            'reported_by' => $reportedBy,
            'assigned_to' => $assignedTo > 0 ? $assignedTo : null,
            'subject' => $subject,
            'description' => $description === '' ? null : $description,
            'status' => in_array($status, ['NEW', 'ASSIGNED', 'IN_PROGRESS', 'PENDING', 'CLOSED'], true) ? $status : 'NEW',
            'pending_reason_id' => $pendingReasonId,
            'sla_id' => $slaId,
            'response_due' => $responseDue === '' ? null : $responseDue,
            'resolution_due' => $resolutionDue === '' ? null : $resolutionDue,
            'closure_remark' => $closureRemark === '' ? null : $closureRemark,
            'updated_by' => $userId,
        ];

        if ($incidentId > 0) {
            $oldData = $this->incidentModel->find($incidentId);
            $this->incidentModel->db->transStart();
            $this->incidentModel->update($incidentId, $data);
            $this->incidentModel->db->transComplete();

            if (! $this->incidentModel->db->transStatus()) {
                return ['success' => false, 'message' => 'Unable to update incident.'];
            }

            $this->activityLogService->record('Updated incident', 'incident', $incidentId, $userId, $request);
            $this->auditLogService->record('incidents', $incidentId, 'UPDATE', $oldData, $this->incidentModel->find($incidentId), $userId, $request);

            return ['success' => true, 'message' => 'Incident updated successfully.', 'incident_id' => $incidentId];
        }

        $data['created_by'] = $userId;
        $this->incidentModel->db->transStart();
        $incidentId = (int) $this->incidentModel->insert($data);
        $this->incidentModel->db->transComplete();

        if (! $this->incidentModel->db->transStatus() || $incidentId <= 0) {
            return ['success' => false, 'message' => 'Unable to create incident.'];
        }

        $newData = $this->incidentModel->find($incidentId);
        $this->activityLogService->record('Created incident', 'incident', $incidentId, $userId, $request);
        $this->auditLogService->record('incidents', $incidentId, 'INSERT', null, $newData, $userId, $request);

        return ['success' => true, 'message' => 'Incident created successfully.', 'incident_id' => $incidentId];
    }

    public function close(int $incidentId, string $closureRemark, IncomingRequest $request, Session $session): array
    {
        if ($incidentId <= 0) {
            return ['success' => false, 'message' => 'Incident id is required.'];
        }

        $incident = $this->incidentModel->find($incidentId);
        if ($incident === null) {
            return ['success' => false, 'message' => 'Incident not found.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $oldData = $incident;
        $this->incidentModel->db->transStart();
        $this->incidentModel->update($incidentId, [
            'status' => 'CLOSED',
            'closure_remark' => $closureRemark === '' ? null : $closureRemark,
            'closed_on' => date('Y-m-d H:i:s'),
            'updated_by' => $userId,
        ]);
        $this->incidentModel->db->transComplete();

        if (! $this->incidentModel->db->transStatus()) {
            return ['success' => false, 'message' => 'Unable to close incident.'];
        }

        $this->activityLogService->record('Closed incident', 'incident', $incidentId, $userId, $request);
        $this->auditLogService->record('incidents', $incidentId, 'UPDATE', $oldData, $this->incidentModel->find($incidentId), $userId, $request);

        return ['success' => true, 'message' => 'Incident closed successfully.'];
    }
}
