<?php

namespace App\Models;
use App\Core\BaseModel;
class RoleModel extends BaseModel
{
    protected $table            = 'inc_role';
    protected $primaryKey       = 'id';

    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $protectFields    = true;

    protected $allowedFields = [
        'code',
        'name',
        'description',
        'display_order',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected bool $allowEmptyInserts = false;

    protected bool $updateOnlyChanged = true;

    protected array $casts = [];

    protected array $castHandlers = [];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';

    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [

        'code' => [
            'label' => 'Role Code',
            'rules' => 'required|min_length[2]|max_length[30]|is_unique[inc_role.code,id,{id}]',
        ],

        'name' => [
            'label' => 'Role Name',
            'rules' => 'required|min_length[2]|max_length[100]|is_unique[inc_role.name,id,{id}]',
        ],

        'display_order' => [
            'label' => 'Display Order',
            'rules' => 'permit_empty|integer',
        ],

        'is_active' => [
            'label' => 'Status',
            'rules' => 'permit_empty|in_list[0,1]',
        ],
    ];

    protected $validationMessages = [];

    protected $skipValidation = false;

    protected $cleanValidationRules = true;
}