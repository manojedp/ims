<?php

namespace App\Controllers\Masters;

use App\Controllers\BaseController;
use App\Services\ItemService;
use CodeIgniter\HTTP\ResponseInterface;

class Item extends BaseController
{
    public function __construct(private readonly ItemService $itemService = new ItemService())
    {
    }

    public function index(): string
    {
        return view('masters/item/index', ['pageTitle' => 'Item Master', 'activeMenu' => 'masters.item']);
    }

    public function list(): ResponseInterface
    {
        return $this->response->setJSON(['data' => $this->itemService->list()]);
    }

    public function store(): ResponseInterface
    {
        $result = $this->itemService->save(
            $this->request->getPost(['item_id', 'item_name', 'item_code', 'unit', 'rate', 'description', 'is_active']),
            $this->request,
            session(),
        );

        return $result['success'] ? $this->response->setJSON($result) : $this->response->setStatusCode(422)->setJSON($result);
    }

    public function delete(): ResponseInterface
    {
        $result = $this->itemService->delete((int) ($this->request->getPost('item_id') ?? 0), $this->request, session());

        return $result['success'] ? $this->response->setJSON($result) : $this->response->setStatusCode(422)->setJSON($result);
    }
}
