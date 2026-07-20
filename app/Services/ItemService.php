<?php

namespace App\Services;

use App\Models\ItemModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\Session\Session;

class ItemService
{
    public function __construct(
        private readonly ItemModel $itemModel = new ItemModel(),
        private readonly ActivityLogService $activityLogService = new ActivityLogService(),
        private readonly AuditLogService $auditLogService = new AuditLogService(),
    ) {
    }

    public function list(): array
    {
        return $this->itemModel->orderBy('item_id', 'ASC')->findAll();
    }

    public function save(array $payload, IncomingRequest $request, Session $session): array
    {
        $itemId = (int) ($payload['item_id'] ?? 0);
        $itemName = trim((string) ($payload['item_name'] ?? ''));
        $itemCode = trim((string) ($payload['item_code'] ?? ''));
        $unit = trim((string) ($payload['unit'] ?? ''));
        $rate = (float) ($payload['rate'] ?? 0);
        $description = trim((string) ($payload['description'] ?? ''));
        $isActive = isset($payload['is_active']) && (string) $payload['is_active'] === '1' ? 1 : 0;

        if ($itemName === '') {
            return ['success' => false, 'message' => 'Item name is required.'];
        }

        $duplicate = $this->itemModel->where('item_code', $itemCode)->where('item_id !=', $itemId)->first();
        if ($duplicate !== null) {
            return ['success' => false, 'message' => 'Item code must be unique.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $data = [
            'item_name' => $itemName,
            'item_code' => $itemCode === '' ? null : $itemCode,
            'unit' => $unit === '' ? null : $unit,
            'rate' => $rate,
            'description' => $description === '' ? null : $description,
            'is_active' => $isActive,
            'updated_by' => $userId,
        ];

        if ($itemId > 0) {
            $oldData = $this->itemModel->find($itemId);
            $this->itemModel->db->transStart();
            $this->itemModel->update($itemId, $data);
            $this->itemModel->db->transComplete();
            if (! $this->itemModel->db->transStatus()) {
                return ['success' => false, 'message' => 'Unable to update item.'];
            }
            $this->activityLogService->record('Updated item', 'item', $itemId, $userId, $request);
            $this->auditLogService->record('items', $itemId, 'UPDATE', $oldData, $this->itemModel->find($itemId), $userId, $request);
            return ['success' => true, 'message' => 'Item updated successfully.', 'item_id' => $itemId];
        }

        $data['created_by'] = $userId;
        $this->itemModel->db->transStart();
        $itemId = (int) $this->itemModel->insert($data);
        $this->itemModel->db->transComplete();
        if (! $this->itemModel->db->transStatus() || $itemId <= 0) {
            return ['success' => false, 'message' => 'Unable to create item.'];
        }

        $newData = $this->itemModel->find($itemId);
        $this->activityLogService->record('Created item', 'item', $itemId, $userId, $request);
        $this->auditLogService->record('items', $itemId, 'INSERT', null, $newData, $userId, $request);

        return ['success' => true, 'message' => 'Item created successfully.', 'item_id' => $itemId];
    }

    public function delete(int $itemId, IncomingRequest $request, Session $session): array
    {
        if ($itemId <= 0) {
            return ['success' => false, 'message' => 'Item id is required.'];
        }

        $item = $this->itemModel->find($itemId);
        if ($item === null) {
            return ['success' => false, 'message' => 'Item not found.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $this->itemModel->db->transStart();
        $this->itemModel->delete($itemId);
        $this->itemModel->db->transComplete();
        if (! $this->itemModel->db->transStatus()) {
            return ['success' => false, 'message' => 'Unable to delete item.'];
        }

        $this->activityLogService->record('Deleted item', 'item', $itemId, $userId, $request);
        $this->auditLogService->record('items', $itemId, 'DELETE', $item, null, $userId, $request);

        return ['success' => true, 'message' => 'Item deleted successfully.'];
    }
}
