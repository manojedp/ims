<?php

namespace App\Controllers\Masters;

use App\Controllers\BaseController;
use App\Services\LocationService;
use CodeIgniter\HTTP\ResponseInterface;

class Location extends BaseController
{
    public function __construct(private readonly LocationService $locationService = new LocationService())
    {
    }

    public function index(): string
    {
        return view('masters/location/index', [
            'pageTitle' => 'Location Master',
            'activeMenu' => 'masters.location',
        ]);
    }

    public function list(): ResponseInterface
    {
        return $this->response->setJSON([
            'data' => $this->locationService->list(),
        ]);
    }

    public function store(): ResponseInterface
    {
        $result = $this->locationService->save(
            $this->request->getPost(['location_id', 'location_name', 'location_code', 'address', 'is_active']),
            $this->request,
            session(),
        );

        return $result['success']
            ? $this->response->setJSON($result)
            : $this->response->setStatusCode(422)->setJSON($result);
    }

    public function delete(): ResponseInterface
    {
        $result = $this->locationService->delete(
            (int) ($this->request->getPost('location_id') ?? 0),
            $this->request,
            session(),
        );

        return $result['success']
            ? $this->response->setJSON($result)
            : $this->response->setStatusCode(422)->setJSON($result);
    }
}
