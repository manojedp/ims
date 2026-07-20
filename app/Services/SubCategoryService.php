<?php

namespace App\Services;

use App\Models\SubCategoryModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\Session\Session;

class SubCategoryService
{
    public function __construct(
        private readonly SubCategoryModel $subCategoryModel = new SubCategoryModel(),
        private readonly ActivityLogService $activityLogService = new ActivityLogService(),
        private readonly AuditLogService $auditLogService = new AuditLogService(),
    ) {
    }

    public function list(): array
    {
        return $this->subCategoryModel->select('sub_categories.*, categories.category_name')
            ->join('categories', 'categories.category_id = sub_categories.category_id', 'left')
            ->orderBy('sub_categories.sub_category_id', 'ASC')
            ->findAll();
    }

    public function save(array $payload, IncomingRequest $request, Session $session): array
    {
        $subCategoryId = (int) ($payload['sub_category_id'] ?? 0);
        $categoryId = (int) ($payload['category_id'] ?? 0);
        $subCategoryName = trim((string) ($payload['sub_category_name'] ?? ''));
        $subCategoryCode = trim((string) ($payload['sub_category_code'] ?? ''));
        $description = trim((string) ($payload['description'] ?? ''));
        $isActive = isset($payload['is_active']) && (string) $payload['is_active'] === '1' ? 1 : 0;

        if ($subCategoryName === '') {
            return ['success' => false, 'message' => 'Sub category name is required.'];
        }

        if ($categoryId <= 0) {
            return ['success' => false, 'message' => 'Category is required.'];
        }

        $duplicate = $this->subCategoryModel->where('sub_category_code', $subCategoryCode)
            ->where('sub_category_id !=', $subCategoryId)
            ->first();

        if ($duplicate !== null) {
            return ['success' => false, 'message' => 'Sub category code must be unique.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $data = [
            'category_id' => $categoryId,
            'sub_category_name' => $subCategoryName,
            'sub_category_code' => $subCategoryCode === '' ? null : $subCategoryCode,
            'description' => $description === '' ? null : $description,
            'is_active' => $isActive,
            'updated_by' => $userId,
        ];

        if ($subCategoryId > 0) {
            $oldData = $this->subCategoryModel->find($subCategoryId);
            $this->subCategoryModel->db->transStart();
            $this->subCategoryModel->update($subCategoryId, $data);
            $this->subCategoryModel->db->transComplete();

            if (! $this->subCategoryModel->db->transStatus()) {
                return ['success' => false, 'message' => 'Unable to update sub category.'];
            }

            $this->activityLogService->record('Updated sub category', 'subcategory', $subCategoryId, $userId, $request);
            $this->auditLogService->record('sub_categories', $subCategoryId, 'UPDATE', $oldData, $this->subCategoryModel->find($subCategoryId), $userId, $request);

            return ['success' => true, 'message' => 'Sub category updated successfully.', 'sub_category_id' => $subCategoryId];
        }

        $data['created_by'] = $userId;
        $this->subCategoryModel->db->transStart();
        $subCategoryId = (int) $this->subCategoryModel->insert($data);
        $this->subCategoryModel->db->transComplete();

        if (! $this->subCategoryModel->db->transStatus() || $subCategoryId <= 0) {
            return ['success' => false, 'message' => 'Unable to create sub category.'];
        }

        $newData = $this->subCategoryModel->find($subCategoryId);
        $this->activityLogService->record('Created sub category', 'subcategory', $subCategoryId, $userId, $request);
        $this->auditLogService->record('sub_categories', $subCategoryId, 'INSERT', null, $newData, $userId, $request);

        return ['success' => true, 'message' => 'Sub category created successfully.', 'sub_category_id' => $subCategoryId];
    }

    public function delete(int $subCategoryId, IncomingRequest $request, Session $session): array
    {
        if ($subCategoryId <= 0) {
            return ['success' => false, 'message' => 'Sub category id is required.'];
        }

        $subCategory = $this->subCategoryModel->find($subCategoryId);

        if ($subCategory === null) {
            return ['success' => false, 'message' => 'Sub category not found.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $this->subCategoryModel->db->transStart();
        $this->subCategoryModel->delete($subCategoryId);
        $this->subCategoryModel->db->transComplete();

        if (! $this->subCategoryModel->db->transStatus()) {
            return ['success' => false, 'message' => 'Unable to delete sub category.'];
        }

        $this->activityLogService->record('Deleted sub category', 'subcategory', $subCategoryId, $userId, $request);
        $this->auditLogService->record('sub_categories', $subCategoryId, 'DELETE', $subCategory, null, $userId, $request);

        return ['success' => true, 'message' => 'Sub category deleted successfully.'];
    }
}
