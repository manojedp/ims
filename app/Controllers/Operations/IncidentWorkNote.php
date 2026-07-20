<?php

namespace App\Controllers\Operations;

use App\Controllers\BaseController;
use App\Services\IncidentWorkNoteService;
use CodeIgniter\HTTP\ResponseInterface;

class IncidentWorkNote extends BaseController
{
    public function __construct(private readonly IncidentWorkNoteService $workNoteService = new IncidentWorkNoteService())
    {
    }

    public function list(): ResponseInterface
    {
        return $this->response->setJSON(['data' => $this->workNoteService->list((int) ($this->request->getGet('incident_id') ?? 0))]);
    }

    public function store(): ResponseInterface
    {
        $result = $this->workNoteService->save(
            $this->request->getPost(['incident_id', 'user_id', 'work_note', 'is_internal']),
            $this->request,
            session(),
        );

        return $result['success'] ? $this->response->setJSON($result) : $this->response->setStatusCode(422)->setJSON($result);
    }
}
