<?php

namespace App\Validation;

class MasterRules
{
    public static function departmentRules(): array
    {
        return [
            'department_name' => 'required|min_length[2]|max_length[150]',
            'department_code' => 'permit_empty|max_length[30]',
            'description' => 'permit_empty|max_length[255]',
        ];
    }
}
