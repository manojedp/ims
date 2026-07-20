<?php

namespace App\Controllers\Masters;

use App\Controllers\BaseController;
use App\Services\SubCategoryService;
use CodeIgniter\HTTP\ResponseInterface;

class SubCategory extends BaseController
{
    public function __construct(private readonly SubCategoryService $subCategoryService = new SubCategoryService())
    {
    }

    public function index(): string
    {
        return view('masters/subcategory/index', [
            'pageTitle' => 'Sub Category Master',
            'activeMenu' => 'masters.subcategory',
        ]);
    }

    public function list(): ResponseInterface
    {
        return $this->response->setJSON([
            'data' => $this->subCategoryService->list(),
        ]);
    }

    public function store(): ResponseInterface
    {
        $result = $this->subCategoryService->save(
            $this->request->getPost(['sub_category_id', 'category_id', 'sub_category_name', 'sub_category_code', 'description', 'is_active']),
            $this->request,
            session(),
        );

        return $result['success']
            ? $this->response->setJSON($result)
            : $this->response->setStatusCode(422)->setJSON($result);
    }

    public function delete(): ResponseInterface
    {
        $result = $this->subCategoryService->delete(
            (int) ($this->request->getPost('sub_category_id') ?? 0),
            $this->request,
            session(),
        );

        return $result['success']
            ? $this->response->setJSON($result)
            : $this->response->setStatusCode(422)->setJSON($result);
    }
}
