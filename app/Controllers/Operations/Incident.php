<?php

namespace App\Controllers\Operations;

use App\Controllers\BaseController;
use App\Services\IncidentService;
use CodeIgniter\HTTP\ResponseInterface;

class Incident extends BaseController
{
    public function __construct(private readonly IncidentService $incidentService = new IncidentService())
    {
    }

    public function index(): string
    {
        return view('incidents/index', ['pageTitle' => 'Incident Management', 'activeMenu' => 'incidents']);
    }

    public function list(): ResponseInterface
    {
        return $this->response->setJSON(['data' => $this->incidentService->list()]);
    }

    public function store(): ResponseInterface
    {
        $result = $this->incidentService->save(
            $this->request->getPost([
                'incident_id',
                'incident_no',
                'incident_date',
                'department_id',
                'location_id',
                'category_id',
                'sub_category_id',
                'priority_id',
                'vendor_id',
                'reported_by',
                'assigned_to',
                'subject',
                'description',
                'status',
                'pending_reason_id',
                'sla_id',
                'response_due',
                'resolution_due',
                'closure_remark',
            ]),
            $this->request,
            session(),
        );

        return $result['success'] ? $this->response->setJSON($result) : $this->response->setStatusCode(422)->setJSON($result);
    }

    public function close(): ResponseInterface
    {
        $result = $this->incidentService->close(
            (int) ($this->request->getPost('incident_id') ?? 0),
            (string) ($this->request->getPost('closure_remark') ?? ''),
            $this->request,
            session(),
        );

        return $result['success'] ? $this->response->setJSON($result) : $this->response->setStatusCode(422)->setJSON($result);
    }
}
