<?php

namespace App\Services;

use App\Models\IncidentAttachmentModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\Session\Session;

class AttachmentService
{
    public function __construct(
        private readonly IncidentAttachmentModel $attachmentModel = new IncidentAttachmentModel(),
        private readonly ActivityLogService $activityLogService = new ActivityLogService(),
        private readonly AuditLogService $auditLogService = new AuditLogService(),
    ) {
    }

    public function list(int $incidentId): array
    {
        if ($incidentId <= 0) {
            return [];
        }

        return $this->attachmentModel->where('incident_id', $incidentId)->orderBy('attachment_id', 'DESC')->findAll();
    }

    public function upload(IncomingRequest $request, Session $session): array
    {
        $incidentId = (int) ($request->getPost('incident_id') ?? 0);
        $uploadedBy = (int) ($request->getPost('uploaded_by') ?? 0);

        if ($incidentId <= 0 || $uploadedBy <= 0) {
            return ['success' => false, 'message' => 'Incident and uploader are required.'];
        }

        $files = $request->getFiles();
        if (! isset($files['attachment']) || ! $files['attachment']->isValid()) {
            return ['success' => false, 'message' => 'Attachment file is required.'];
        }

        $file = $files['attachment'];
        $path = WRITEPATH . 'uploads/incident_' . $incidentId;
        if (! is_dir($path)) {
            mkdir($path, 0777, true);
        }

        $storedName = $file->getRandomName();
        $file->move($path, $storedName);

        $data = [
            'incident_id' => $incidentId,
            'uploaded_by' => $uploadedBy,
            'original_name' => $file->getClientName(),
            'stored_name' => $storedName,
            'file_path' => $path . DIRECTORY_SEPARATOR . $storedName,
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
        ];

        $this->attachmentModel->db->transStart();
        $attachmentId = (int) $this->attachmentModel->insert($data);
        $this->attachmentModel->db->transComplete();

        if (! $this->attachmentModel->db->transStatus() || $attachmentId <= 0) {
            return ['success' => false, 'message' => 'Unable to upload attachment.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $sessionUserId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;
        $this->activityLogService->record('Uploaded incident attachment', 'incident', $incidentId, $sessionUserId, $request);
        $this->auditLogService->record('incident_attachments', $attachmentId, 'INSERT', null, $this->attachmentModel->find($attachmentId), $sessionUserId, $request);

        return ['success' => true, 'message' => 'Attachment uploaded successfully.'];
    }
}
