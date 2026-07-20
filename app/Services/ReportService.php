<?php

namespace App\Services;

use App\Models\ReportModel;

class ReportService
{
    public function __construct(private readonly ReportModel $reportModel = new ReportModel())
    {
    }

    public function summary(): array
    {
        return $this->reportModel->getSummary();
    }
}
