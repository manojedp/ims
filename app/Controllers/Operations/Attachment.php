<?php

namespace App\Controllers\Operations;

use App\Controllers\BaseController;
use App\Services\AttachmentService;
use CodeIgniter\HTTP\ResponseInterface;

class Attachment extends BaseController
{
    public function __construct(private readonly AttachmentService $attachmentService = new AttachmentService())
    {
    }

    public function list(): ResponseInterface
    {
        return $this->response->setJSON(['data' => $this->attachmentService->list((int) ($this->request->getGet('incident_id') ?? 0))]);
    }

    public function upload(): ResponseInterface
    {
        $result = $this->attachmentService->upload($this->request, session());
        return $result['success'] ? $this->response->setJSON($result) : $this->response->setStatusCode(422)->setJSON($result);
    }
}
