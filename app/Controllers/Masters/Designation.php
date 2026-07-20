<?php

namespace App\Controllers\Masters;

use App\Controllers\BaseController;
use App\Services\DesignationService;
use CodeIgniter\HTTP\ResponseInterface;

class Designation extends BaseController
{
    public function __construct(private readonly DesignationService $designationService = new DesignationService())
    {
    }

    public function index(): string
    {
        return view('masters/designation/index', [
            'pageTitle' => 'Designation Master',
            'activeMenu' => 'masters.designation',
        ]);
    }

    public function list(): ResponseInterface
    {
        return $this->response->setJSON([
            'data' => $this->designationService->list(),
        ]);
    }

    public function store(): ResponseInterface
    {
        $result = $this->designationService->save(
            $this->request->getPost(['designation_id', 'designation_name', 'designation_code', 'description', 'is_active']),
            $this->request,
            session(),
        );

        return $result['success']
            ? $this->response->setJSON($result)
            : $this->response->setStatusCode(422)->setJSON($result);
    }

    public function delete(): ResponseInterface
    {
        $result = $this->designationService->delete(
            (int) ($this->request->getPost('designation_id') ?? 0),
            $this->request,
            session(),
        );

        return $result['success']
            ? $this->response->setJSON($result)
            : $this->response->setStatusCode(422)->setJSON($result);
    }
}
