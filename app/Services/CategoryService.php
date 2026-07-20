<?php

namespace App\Services;

use App\Models\CategoryModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\Session\Session;

class CategoryService
{
    public function __construct(
        private readonly CategoryModel $categoryModel = new CategoryModel(),
        private readonly ActivityLogService $activityLogService = new ActivityLogService(),
        private readonly AuditLogService $auditLogService = new AuditLogService(),
    ) {
    }

    public function list(): array
    {
        return $this->categoryModel->orderBy('category_id', 'ASC')->findAll();
    }

    public function save(array $payload, IncomingRequest $request, Session $session): array
    {
        $categoryId = (int) ($payload['category_id'] ?? 0);
        $categoryName = trim((string) ($payload['category_name'] ?? ''));
        $categoryCode = trim((string) ($payload['category_code'] ?? ''));
        $description = trim((string) ($payload['description'] ?? ''));
        $isActive = isset($payload['is_active']) && (string) $payload['is_active'] === '1' ? 1 : 0;

        if ($categoryName === '') {
            return ['success' => false, 'message' => 'Category name is required.'];
        }

        $duplicate = $this->categoryModel->where('category_code', $categoryCode)
            ->where('category_id !=', $categoryId)
            ->first();

        if ($duplicate !== null) {
            return ['success' => false, 'message' => 'Category code must be unique.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $data = [
            'category_name' => $categoryName,
            'category_code' => $categoryCode === '' ? null : $categoryCode,
            'description' => $description === '' ? null : $description,
            'is_active' => $isActive,
            'updated_by' => $userId,
        ];

        if ($categoryId > 0) {
            $oldData = $this->categoryModel->find($categoryId);
            $this->categoryModel->db->transStart();
            $this->categoryModel->update($categoryId, $data);
            $this->categoryModel->db->transComplete();

            if (! $this->categoryModel->db->transStatus()) {
                return ['success' => false, 'message' => 'Unable to update category.'];
            }

            $this->activityLogService->record('Updated category', 'category', $categoryId, $userId, $request);
            $this->auditLogService->record('categories', $categoryId, 'UPDATE', $oldData, $this->categoryModel->find($categoryId), $userId, $request);

            return ['success' => true, 'message' => 'Category updated successfully.', 'category_id' => $categoryId];
        }

        $data['created_by'] = $userId;
        $this->categoryModel->db->transStart();
        $categoryId = (int) $this->categoryModel->insert($data);
        $this->categoryModel->db->transComplete();

        if (! $this->categoryModel->db->transStatus() || $categoryId <= 0) {
            return ['success' => false, 'message' => 'Unable to create category.'];
        }

        $newData = $this->categoryModel->find($categoryId);
        $this->activityLogService->record('Created category', 'category', $categoryId, $userId, $request);
        $this->auditLogService->record('categories', $categoryId, 'INSERT', null, $newData, $userId, $request);

        return ['success' => true, 'message' => 'Category created successfully.', 'category_id' => $categoryId];
    }

    public function delete(int $categoryId, IncomingRequest $request, Session $session): array
    {
        if ($categoryId <= 0) {
            return ['success' => false, 'message' => 'Category id is required.'];
        }

        $category = $this->categoryModel->find($categoryId);

        if ($category === null) {
            return ['success' => false, 'message' => 'Category not found.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $this->categoryModel->db->transStart();
        $this->categoryModel->delete($categoryId);
        $this->categoryModel->db->transComplete();

        if (! $this->categoryModel->db->transStatus()) {
            return ['success' => false, 'message' => 'Unable to delete category.'];
        }

        $this->activityLogService->record('Deleted category', 'category', $categoryId, $userId, $request);
        $this->auditLogService->record('categories', $categoryId, 'DELETE', $category, null, $userId, $request);

        return ['success' => true, 'message' => 'Category deleted successfully.'];
    }
}
