<?php

namespace App\Controllers\Masters;

use App\Controllers\BaseController;
use App\Services\DepartmentService;
use CodeIgniter\HTTP\ResponseInterface;

class Department extends BaseController
{
    public function __construct(private readonly DepartmentService $departmentService = new DepartmentService())
    {
    }

    public function index(): string
    {
        return view('masters/department/index', [
            'pageTitle' => 'Department Master',
            'activeMenu' => 'masters.department',
        ]);
    }

    public function list(): ResponseInterface
    {
        return $this->response->setJSON([
            'data' => $this->departmentService->list(),
        ]);
    }

    public function store(): ResponseInterface
    {
        $result = $this->departmentService->save(
            $this->request->getPost([
                'department_id',
                'department_name',
                'department_code',
                'description',
                'is_active',
            ]),
            $this->request,
            session(),
        );

        if ($result['success']) {
            return $this->response->setJSON($result);
        }

        return $this->response->setStatusCode(422)->setJSON($result);
    }

    public function delete(): ResponseInterface
    {
        $result = $this->departmentService->delete(
            (int) ($this->request->getPost('department_id') ?? 0),
            $this->request,
            session(),
        );

        if ($result['success']) {
            return $this->response->setJSON($result);
        }

        return $this->response->setStatusCode(422)->setJSON($result);
    }
}
