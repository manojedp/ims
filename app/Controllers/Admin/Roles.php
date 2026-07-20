<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RoleModel;

class Roles extends BaseController
{
    protected RoleModel $roleModel;

    public function __construct()
    {
        $this->roleModel = new RoleModel();
    }

    /**
     * Role List
     */
    public function index()
    {
        $data = [
            'title' => 'Role Management',
            'roles' => $this->roleModel
                ->orderBy('display_order', 'ASC')
                ->orderBy('name', 'ASC')
                ->findAll(),
        ];

        return view('admin/roles/index', $data);
    }

    /**
     * Create Role
     */
    public function store()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        $rules = [
            'code' => 'required|max_length[30]|is_unique[inc_role.code]',
            'name' => 'required|max_length[100]|is_unique[inc_role.name]',
            'display_order' => 'permit_empty|integer',
            'is_active' => 'required|in_list[0,1]',
        ];

        if (!$this->validate($rules)) {

            return $this->response->setJSON([
                'status' => false,
                'message' => 'Validation failed.',
                'errors' => $this->validator->getErrors()
            ]);
        }

        try {

            $this->roleModel->insert([
                'code'          => strtoupper(trim($this->request->getPost('code'))),
                'name'          => trim($this->request->getPost('name')),
                'description'   => trim($this->request->getPost('description')),
                'display_order' => (int)$this->request->getPost('display_order'),
                'is_active'     => (int)$this->request->getPost('is_active'),
                'created_by'    => session()->get('user_id') ?? null,
            ]);

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Role created successfully.'
            ]);

        } catch (\Throwable $e) {

            return $this->response->setJSON([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Get Role
     */
    public function edit($id = null)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        $role = $this->roleModel->find($id);

        if (!$role) {

            return $this->response->setJSON([
                'status' => false,
                'message' => 'Role not found.'
            ]);
        }

        return $this->response->setJSON([
            'status' => true,
            'data' => $role
        ]);
    }

    /**
     * Update Role
     */
    public function update($id = null)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        $rules = [
            'code' => "required|max_length[30]|is_unique[inc_role.code,id,{$id}]",
            'name' => "required|max_length[100]|is_unique[inc_role.name,id,{$id}]",
            'display_order' => 'permit_empty|integer',
            'is_active' => 'required|in_list[0,1]',
        ];

        if (!$this->validate($rules)) {

            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        try {

            $this->roleModel->update($id, [

                'code'          => strtoupper(trim($this->request->getPost('code'))),
                'name'          => trim($this->request->getPost('name')),
                'description'   => trim($this->request->getPost('description')),
                'display_order' => (int)$this->request->getPost('display_order'),
                'is_active'     => (int)$this->request->getPost('is_active'),
                'updated_by'    => session()->get('user_id') ?? null,

            ]);

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Role updated successfully.'
            ]);

        } catch (\Throwable $e) {

            return $this->response->setJSON([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Delete Role (Soft Delete)
     */
    public function delete($id = null)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        $role = $this->roleModel->find($id);

        if (!$role) {

            return $this->response->setJSON([
                'status' => false,
                'message' => 'Role not found.'
            ]);
        }

        try {

            $this->roleModel->delete($id);

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Role deleted successfully.'
            ]);

        } catch (\Throwable $e) {

            return $this->response->setJSON([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}