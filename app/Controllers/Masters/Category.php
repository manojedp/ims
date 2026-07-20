<?php

namespace App\Controllers\Masters;

use App\Controllers\BaseController;
use App\Services\CategoryService;
use CodeIgniter\HTTP\ResponseInterface;

class Category extends BaseController
{
    public function __construct(private readonly CategoryService $categoryService = new CategoryService())
    {
    }

    public function index(): string
    {
        return view('masters/category/index', [
            'pageTitle' => 'Category Master',
            'activeMenu' => 'masters.category',
        ]);
    }

    public function list(): ResponseInterface
    {
        return $this->response->setJSON([
            'data' => $this->categoryService->list(),
        ]);
    }

    public function store(): ResponseInterface
    {
        $result = $this->categoryService->save(
            $this->request->getPost(['category_id', 'category_name', 'category_code', 'description', 'is_active']),
            $this->request,
            session(),
        );

        return $result['success']
            ? $this->response->setJSON($result)
            : $this->response->setStatusCode(422)->setJSON($result);
    }

    public function delete(): ResponseInterface
    {
        $result = $this->categoryService->delete(
            (int) ($this->request->getPost('category_id') ?? 0),
            $this->request,
            session(),
        );

        return $result['success']
            ? $this->response->setJSON($result)
            : $this->response->setStatusCode(422)->setJSON($result);
    }
}
