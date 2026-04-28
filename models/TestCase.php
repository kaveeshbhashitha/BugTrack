<?php
declare(strict_types=1);

class TestCase extends BaseModel
{
    public function all(array $filters = []): array
    {
        $sql = 'SELECT t.*, p.name AS project_name,
                (
                    SELECT GROUP_CONCAT(b.bug_code ORDER BY b.created_at DESC SEPARATOR ", ")
                    FROM bugs b
                    WHERE b.test_case_id = t.id
                ) AS linked_bug_codes
                FROM test_cases t
                JOIN projects p ON p.id = t.project_id WHERE 1=1';
        $params = [];

        if (!empty($filters['project_id'])) {
            $sql .= ' AND t.project_id = :project_id';
            $params['project_id'] = $filters['project_id'];
        }
        if (!empty($filters['status'])) {
            $sql .= ' AND t.status = :status';
            $params['status'] = $filters['status'];
        }
        if (!empty($filters['priority'])) {
            $sql .= ' AND t.priority = :priority';
            $params['priority'] = $filters['priority'];
        }

        $sql .= ' ORDER BY t.created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function get(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM test_cases WHERE id=:id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function save(array $data): int
    {
        if (!empty($data['id'])) {
            $stmt = $this->db->prepare(
                'UPDATE test_cases SET title=:title, description=:description, preconditions=:preconditions,
                steps=:steps, expected_result=:expected_result, actual_result=:actual_result, status=:status,
                priority=:priority, project_id=:project_id WHERE id=:id'
            );
            $stmt->execute([
                'id' => $data['id'],
                'title' => $data['title'],
                'description' => $data['description'],
                'preconditions' => $data['preconditions'],
                'steps' => $data['steps'],
                'expected_result' => $data['expected_result'],
                'actual_result' => $data['actual_result'],
                'status' => $data['status'],
                'priority' => $data['priority'],
                'project_id' => $data['project_id'],
            ]);
            return (int)$data['id'];
        }

        $stmt = $this->db->prepare(
            'INSERT INTO test_cases(test_case_code, title, description, preconditions, steps, expected_result, actual_result,
            status, priority, project_id, created_at)
            VALUES (:test_case_code, :title, :description, :preconditions, :steps, :expected_result, :actual_result, :status,
            :priority, :project_id, NOW())'
        );
        $stmt->execute([
            'test_case_code' => $data['test_case_code'],
            'title' => $data['title'],
            'description' => $data['description'],
            'preconditions' => $data['preconditions'],
            'steps' => $data['steps'],
            'expected_result' => $data['expected_result'],
            'actual_result' => $data['actual_result'],
            'status' => $data['status'],
            'priority' => $data['priority'],
            'project_id' => $data['project_id'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM test_cases WHERE id=:id');
        $stmt->execute(['id' => $id]);
    }

    public function bulkStatus(array $ids, string $status): void
    {
        if (empty($ids)) {
            return;
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "UPDATE test_cases SET status=? WHERE id IN ({$placeholders})";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(array_merge([$status], $ids));
    }
}
