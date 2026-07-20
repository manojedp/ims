<?php

namespace App\Controllers\Masters;

use App\Controllers\BaseController;
use App\Services\VendorService;
use CodeIgniter\HTTP\ResponseInterface;

class Vendor extends BaseController
{
    public function __construct(private readonly VendorService $vendorService = new VendorService())
    {
    }

    public function index(): string
    {
        return view('masters/vendor/index', [
            'pageTitle' => 'Vendor Master',
            'activeMenu' => 'masters.vendor',
        ]);
    }

    public function list(): ResponseInterface
    {
        return $this->response->setJSON([
            'data' => $this->vendorService->list(),
        ]);
    }

    public function store(): ResponseInterface
    {
        $result = $this->vendorService->save(
            $this->request->getPost(['vendor_id', 'vendor_name', 'vendor_code', 'contact_person', 'mobile', 'email', 'address', 'gst_no', 'is_active']),
            $this->request,
            session(),
        );

        return $result['success']
            ? $this->response->setJSON($result)
            : $this->response->setStatusCode(422)->setJSON($result);
    }

    public function delete(): ResponseInterface
    {
        $result = $this->vendorService->delete(
            (int) ($this->request->getPost('vendor_id') ?? 0),
            $this->request,
            session(),
        );

        return $result['success']
            ? $this->response->setJSON($result)
            : $this->response->setStatusCode(422)->setJSON($result);
    }
}
