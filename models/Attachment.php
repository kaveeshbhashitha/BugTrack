<?php
declare(strict_types=1);

class Attachment extends BaseModel
{
    public function add(string $entityType, int $entityId, string $fileName, string $filePath): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO attachments(entity_type, entity_id, file_name, file_path, created_at)
             VALUES(:entity_type, :entity_id, :file_name, :file_path, NOW())'
        );
        $stmt->execute([
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'file_name' => $fileName,
            'file_path' => $filePath,
        ]);
    }

    public function getFor(string $entityType, int $entityId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM attachments WHERE entity_type=:entity_type AND entity_id=:entity_id ORDER BY created_at DESC'
        );
        $stmt->execute([
            'entity_type' => $entityType,
            'entity_id' => $entityId,
        ]);
        return $stmt->fetchAll();
    }

    public function getGroupedFor(string $entityType, array $entityIds): array
    {
        if (empty($entityIds)) {
            return [];
        }

        $entityIds = array_values(array_map('intval', $entityIds));
        $placeholders = implode(',', array_fill(0, count($entityIds), '?'));
        $sql = "SELECT entity_id, file_name FROM attachments WHERE entity_type=? AND entity_id IN ({$placeholders}) ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(array_merge([$entityType], $entityIds));
        $rows = $stmt->fetchAll();

        $grouped = [];
        foreach ($rows as $row) {
            $id = (int)$row['entity_id'];
            if (!isset($grouped[$id])) {
                $grouped[$id] = [];
            }
            $grouped[$id][] = $row['file_name'];
        }

        return $grouped;
    }
}
