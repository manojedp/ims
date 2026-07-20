<?php

namespace App\Controllers;

use App\Core\BaseCrudController;

class Test extends BaseCrudController
{
    public function index()
    {
        return $this->success(
            'BaseCrudController Working',
            [
                'controller' => __CLASS__,
                'method'     => __FUNCTION__,
            ]
        );
    }
}