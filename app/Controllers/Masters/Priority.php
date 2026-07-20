<?php

namespace App\Controllers\Masters;

use App\Controllers\BaseController;
use App\Services\PriorityService;
use CodeIgniter\HTTP\ResponseInterface;

class Priority extends BaseController
{
    public function __construct(private readonly PriorityService $priorityService = new PriorityService())
    {
    }

    public function index(): string
    {
        return view('masters/priority/index', ['pageTitle' => 'Priority Master', 'activeMenu' => 'masters.priority']);
    }

    public function list(): ResponseInterface
    {
        return $this->response->setJSON(['data' => $this->priorityService->list()]);
    }

    public function store(): ResponseInterface
    {
        $result = $this->priorityService->save(
            $this->request->getPost(['priority_id', 'priority_name', 'priority_code', 'sla_minutes', 'color_code', 'is_active']),
            $this->request,
            session(),
        );

        return $result['success'] ? $this->response->setJSON($result) : $this->response->setStatusCode(422)->setJSON($result);
    }

    public function delete(): ResponseInterface
    {
        $result = $this->priorityService->delete((int) ($this->request->getPost('priority_id') ?? 0), $this->request, session());

        return $result['success'] ? $this->response->setJSON($result) : $this->response->setStatusCode(422)->setJSON($result);
    }
}
