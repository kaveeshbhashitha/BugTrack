<?php
declare(strict_types=1);

class Bug extends BaseModel
{
    public function all(array $filters = []): array
    {
        $sql = 'SELECT b.*, p.name AS project_name, tc.test_case_code
                FROM bugs b
                JOIN projects p ON p.id = b.project_id
                LEFT JOIN test_cases tc ON tc.id = b.test_case_id
                WHERE 1=1';
        $params = [];

        if (!empty($filters['project_id'])) {
            $sql .= ' AND b.project_id = :project_id';
            $params['project_id'] = $filters['project_id'];
        }
        if (!empty($filters['status'])) {
            $sql .= ' AND b.status = :status';
            $params['status'] = $filters['status'];
        }
        if (!empty($filters['severity'])) {
            $sql .= ' AND b.severity = :severity';
            $params['severity'] = $filters['severity'];
        }
        $sql .= ' ORDER BY b.created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function get(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT b.*, p.name AS project_name, tc.test_case_code
             FROM bugs b
             JOIN projects p ON p.id = b.project_id
             LEFT JOIN test_cases tc ON tc.id = b.test_case_id
             WHERE b.id=:id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getByTestCaseId(int $testCaseId): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, bug_code, title, status, severity FROM bugs WHERE test_case_id=:test_case_id ORDER BY created_at DESC'
        );
        $stmt->execute(['test_case_id' => $testCaseId]);
        return $stmt->fetchAll();
    }

    public function save(array $data): int
    {
        if (!empty($data['id'])) {
            $stmt = $this->db->prepare(
                'UPDATE bugs SET title=:title, description=:description, steps_to_reproduce=:steps_to_reproduce,
                expected_result=:expected_result, actual_result=:actual_result, severity=:severity, status=:status,
                project_id=:project_id, test_case_id=:test_case_id WHERE id=:id'
            );
            $stmt->execute([
                'id' => $data['id'],
                'title' => $data['title'],
                'description' => $data['description'],
                'steps_to_reproduce' => $data['steps_to_reproduce'],
                'expected_result' => $data['expected_result'],
                'actual_result' => $data['actual_result'],
                'severity' => $data['severity'],
                'status' => $data['status'],
                'project_id' => $data['project_id'],
                'test_case_id' => $data['test_case_id'],
            ]);
            return (int)$data['id'];
        }

        $stmt = $this->db->prepare(
            'INSERT INTO bugs(bug_code, title, description, steps_to_reproduce, expected_result, actual_result,
            severity, status, project_id, test_case_id, created_at)
            VALUES(:bug_code, :title, :description, :steps_to_reproduce, :expected_result, :actual_result, :severity,
            :status, :project_id, :test_case_id, NOW())'
        );
        $stmt->execute([
            'bug_code' => $data['bug_code'],
            'title' => $data['title'],
            'description' => $data['description'],
            'steps_to_reproduce' => $data['steps_to_reproduce'],
            'expected_result' => $data['expected_result'],
            'actual_result' => $data['actual_result'],
            'severity' => $data['severity'],
            'status' => $data['status'],
            'project_id' => $data['project_id'],
            'test_case_id' => $data['test_case_id'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM bugs WHERE id=:id');
        $stmt->execute(['id' => $id]);
    }
}
