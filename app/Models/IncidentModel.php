<?php

namespace App\Models;

use CodeIgniter\Model;

class IncidentModel extends Model
{
    protected $table = 'incidents';
    protected $primaryKey = 'incident_id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'incident_no',
        'incident_date',
        'department_id',
        'location_id',
        'category_id',
        'sub_category_id',
        'priority_id',
        'vendor_id',
        'reported_by',
        'assigned_to',
        'subject',
        'description',
        'status',
        'pending_reason_id',
        'sla_id',
        'response_due',
        'resolution_due',
        'assigned_on',
        'work_started_on',
        'pending_on',
        'closed_on',
        'closure_remark',
        'created_by',
        'created_on',
        'updated_by',
        'updated_on',
    ];

    public function getList(): array
    {
        return $this->select([
                'incidents.incident_id',
                'incidents.incident_no',
                'incidents.subject',
                'incidents.status',
                'incidents.incident_date',
                'departments.department_name',
                'locations.location_name',
                'categories.category_name',
                'sub_categories.sub_category_name',
                'priorities.priority_name',
                'vendors.vendor_name',
                'reported.full_name as reported_by_name',
                'assigned.full_name as assigned_to_name',
            ])
            ->join('departments', 'departments.department_id = incidents.department_id', 'left')
            ->join('locations', 'locations.location_id = incidents.location_id', 'left')
            ->join('categories', 'categories.category_id = incidents.category_id', 'left')
            ->join('sub_categories', 'sub_categories.sub_category_id = incidents.sub_category_id', 'left')
            ->join('priorities', 'priorities.priority_id = incidents.priority_id', 'left')
            ->join('vendors', 'vendors.vendor_id = incidents.vendor_id', 'left')
            ->join('users as reported', 'reported.user_id = incidents.reported_by', 'left')
            ->join('users as assigned', 'assigned.user_id = incidents.assigned_to', 'left')
            ->orderBy('incidents.incident_id', 'DESC')
            ->findAll();
    }
}
