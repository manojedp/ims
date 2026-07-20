<?php

namespace App\Controllers\Masters;

use App\Controllers\BaseController;
use App\Services\RoleService;
use CodeIgniter\HTTP\ResponseInterface;

class Role extends BaseController
{
    public function __construct(private readonly RoleService $roleService = new RoleService())
    {
    }

    public function index(): string
    {
        return view('masters/role/index', ['pageTitle' => 'Role Master', 'activeMenu' => 'masters.role']);
    }

    public function list(): ResponseInterface
    {
        return $this->response->setJSON(['data' => $this->roleService->list()]);
    }

    public function store(): ResponseInterface
    {
        $result = $this->roleService->save(
            $this->request->getPost(['role_id', 'role_name', 'role_code', 'description', 'is_active']),
            $this->request,
            session(),
        );

        return $result['success'] ? $this->response->setJSON($result) : $this->response->setStatusCode(422)->setJSON($result);
    }

    public function delete(): ResponseInterface
    {
        $result = $this->roleService->delete((int) ($this->request->getPost('role_id') ?? 0), $this->request, session());

        return $result['success'] ? $this->response->setJSON($result) : $this->response->setStatusCode(422)->setJSON($result);
    }
}
