<?php

namespace App\Services;

use App\Models\IncidentWorkNoteModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\Session\Session;

class IncidentWorkNoteService
{
    public function __construct(
        private readonly IncidentWorkNoteModel $workNoteModel = new IncidentWorkNoteModel(),
        private readonly ActivityLogService $activityLogService = new ActivityLogService(),
        private readonly AuditLogService $auditLogService = new AuditLogService(),
    ) {
    }

    public function list(int $incidentId): array
    {
        if ($incidentId <= 0) {
            return [];
        }

        return $this->workNoteModel->where('incident_id', $incidentId)->orderBy('work_note_id', 'DESC')->findAll();
    }

    public function save(array $payload, IncomingRequest $request, Session $session): array
    {
        $incidentId = (int) ($payload['incident_id'] ?? 0);
        $userId = (int) ($payload['user_id'] ?? 0);
        $workNote = trim((string) ($payload['work_note'] ?? ''));
        $isInternal = isset($payload['is_internal']) && (string) $payload['is_internal'] === '1' ? 1 : 0;

        if ($incidentId <= 0 || $userId <= 0 || $workNote === '') {
            return ['success' => false, 'message' => 'Incident, user, and note are required.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $sessionUserId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $data = [
            'incident_id' => $incidentId,
            'user_id' => $userId,
            'work_note' => $workNote,
            'is_internal' => $isInternal,
        ];

        $this->workNoteModel->db->transStart();
        $noteId = (int) $this->workNoteModel->insert($data);
        $this->workNoteModel->db->transComplete();

        if (! $this->workNoteModel->db->transStatus() || $noteId <= 0) {
            return ['success' => false, 'message' => 'Unable to add work note.'];
        }

        $this->activityLogService->record('Created incident work note', 'incident', $incidentId, $sessionUserId, $request);
        $this->auditLogService->record('incident_work_notes', $noteId, 'INSERT', null, $this->workNoteModel->find($noteId), $sessionUserId, $request);

        return ['success' => true, 'message' => 'Work note added successfully.'];
    }
}
