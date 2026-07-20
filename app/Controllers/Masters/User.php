<?php

namespace App\Controllers\Masters;

use App\Controllers\BaseController;
use App\Services\UserService;
use CodeIgniter\HTTP\ResponseInterface;

class User extends BaseController
{
    public function __construct(private readonly UserService $userService = new UserService())
    {
    }

    public function index(): string
    {
        return view('masters/user/index', ['pageTitle' => 'User Master', 'activeMenu' => 'masters.user']);
    }

    public function list(): ResponseInterface
    {
        return $this->response->setJSON(['data' => $this->userService->list()]);
    }

    public function store(): ResponseInterface
    {
        $result = $this->userService->save(
            $this->request->getPost(['user_id', 'employee_no', 'username', 'password_hash', 'full_name', 'email', 'mobile', 'role_id', 'is_active']),
            $this->request,
            session(),
        );

        return $result['success'] ? $this->response->setJSON($result) : $this->response->setStatusCode(422)->setJSON($result);
    }

    public function delete(): ResponseInterface
    {
        $result = $this->userService->delete((int) ($this->request->getPost('user_id') ?? 0), $this->request, session());

        return $result['success'] ? $this->response->setJSON($result) : $this->response->setStatusCode(422)->setJSON($result);
    }
}
