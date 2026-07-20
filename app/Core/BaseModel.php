<?php

declare(strict_types=1);

/**
 * ===========================================================
 * Incident Management System (IMS)
 * ===========================================================
 * File        : app/Core/BaseModel.php
 * Framework   : CodeIgniter 4.7.4
 * PHP         : 8.2+
 * Status      : Production Ready
 * ===========================================================
 */

namespace App\Core;

use CodeIgniter\Model;

abstract class BaseModel extends Model
{
    /**
     * Return type
     */
    protected $returnType = 'array';

    /**
     * Field Protection
     */
    protected $protectFields = true;

    /**
     * Soft Delete
     */
    protected $useSoftDeletes = true;

    /**
     * Timestamps
     */
    protected $useTimestamps = true;

    protected $dateFormat = 'datetime';

    protected $createdField = 'created_at';

    protected $updatedField = 'updated_at';

    protected $deletedField = 'deleted_at';

    /**
     * Insert / Update Behaviour
     */
    protected bool $allowEmptyInserts = false;

    protected bool $updateOnlyChanged = true;

    /**
     * Validation
     */
    protected $skipValidation = false;

    protected $cleanValidationRules = true;

    /**
     * Casts
     */
    protected array $casts = [];

    protected array $castHandlers = [];

    /**
     * Events
     */
    protected $beforeInsert = [
        'setCreatedBy',
    ];

    protected $beforeUpdate = [
        'setUpdatedBy',
    ];

    /**
     * Automatically fill created_by
     */
    protected function setCreatedBy(array $data): array
    {
        if (! isset($data['data'])) {
            return $data;
        }

        if (! array_key_exists('created_by', $data['data'])) {

            $user = session(config('Ims')->sessionUserKey);

            if (is_array($user) && isset($user['id'])) {
                $data['data']['created_by'] = (int) $user['id'];
            }
        }

        return $data;
    }

    /**
     * Automatically fill updated_by
     */
    protected function setUpdatedBy(array $data): array
    {
        if (! isset($data['data'])) {
            return $data;
        }

        $user = session(config('Ims')->sessionUserKey);

        if (is_array($user) && isset($user['id'])) {
            $data['data']['updated_by'] = (int) $user['id'];
        }

        return $data;
    }

    /**
     * Active Records
     */
    public function active()
    {
        return $this->where('is_active', 1);
    }

    /**
     * Inactive Records
     */
    public function inactive()
    {
        return $this->where('is_active', 0);
    }

    /**
     * Dropdown List
     */
    public function dropdown(
        string $key = 'id',
        string $value = 'name'
    ): array {

        $rows = $this->select("$key,$value")
            ->where('is_active', 1)
            ->orderBy($value)
            ->findAll();

        $result = [];

        foreach ($rows as $row) {
            $result[$row[$key]] = $row[$value];
        }

        return $result;
    }

    /**
     * Next Display Order
     */
    public function nextDisplayOrder(): int
    {
        $row = $this->selectMax('display_order')->first();

        if (! $row) {
            return 1;
        }

        return ((int) $row['display_order']) + 1;
    }

    /**
     * Total Active Records
     */
    public function activeCount(): int
    {
        return $this->where('is_active', 1)->countAllResults();
    }

    /**
     * Total Inactive Records
     */
    public function inactiveCount(): int
    {
        return $this->where('is_active', 0)->countAllResults();
    }
}