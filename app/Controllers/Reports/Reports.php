<?php

namespace App\Controllers\Reports;

use App\Controllers\BaseController;
use App\Services\ReportService;
use CodeIgniter\HTTP\ResponseInterface;

class Reports extends BaseController
{
    public function __construct(private readonly ReportService $reportService = new ReportService())
    {
    }

    public function index(): string
    {
        return view('reports/index', ['pageTitle' => 'Reports', 'activeMenu' => 'reports']);
    }

    public function summary(): ResponseInterface
    {
        return $this->response->setJSON($this->reportService->summary());
    }
}
