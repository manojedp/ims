<?php

namespace App\Controllers;

use App\Core\BaseCrudController;
use App\Models\RoleModel;

class TestModel extends BaseCrudController
{
    public function index()
    {
        $model = new RoleModel();

        return $this->success(
            'BaseModel Working',
            [
                'nextDisplayOrder' => $model->nextDisplayOrder(),
                'activeCount'      => $model->activeCount(),
                'inactiveCount'    => $model->inactiveCount(),
            ]
        );
    }
}