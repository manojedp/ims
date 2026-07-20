<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AccessControlSeeder extends Seeder
{
    public function run(): void
    {
        $this->db->transStart();

        $this->db->table('roles')->ignore(true)->insert([
            'role_name' => 'System Administrator',
            'role_code' => 'SYSTEM_ADMIN',
            'description' => 'Full system access for the IMS administrator.',
        ]);

        foreach ([
            ['Dashboard view', 'dashboard.view', 'Dashboard'],
            ['Role manage', 'role.manage', 'Administration'],
            ['User manage', 'user.manage', 'Administration'],
            ['Master data manage', 'master.manage', 'Master'],
            ['Incident create', 'incident.create', 'Incident'],
            ['Incident view', 'incident.view', 'Incident'],
            ['Incident assign', 'incident.assign', 'Incident'],
            ['Incident update', 'incident.update', 'Incident'],
            ['Incident close', 'incident.close', 'Incident'],
            ['Report view', 'report.view', 'Reports'],
        ] as [$permissionName, $permissionCode, $moduleName]) {
            $this->db->table('permissions')->ignore(true)->insert([
                'permission_name' => $permissionName,
                'permission_code' => $permissionCode,
                'module_name' => $moduleName,
            ]);
        }

        $administrator = $this->db->table('roles')->select('role_id')
            ->where('role_code', 'SYSTEM_ADMIN')->get()->getRowArray();
        $permissions = $this->db->table('permissions')->select('permission_id')->get()->getResultArray();

        if ($administrator !== null) {
            foreach ($permissions as $permission) {
                $this->db->table('role_permissions')->ignore(true)->insert([
                    'role_id' => $administrator['role_id'],
                    'permission_id' => $permission['permission_id'],
                ]);
            }
        }

        $this->db->transComplete();

        if (! $this->db->transStatus()) {
            throw new \RuntimeException('Unable to seed access control data.');
        }
    }
}
