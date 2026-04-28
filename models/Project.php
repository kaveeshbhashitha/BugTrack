<?php
declare(strict_types=1);

class Project extends BaseModel
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM projects ORDER BY created_at DESC')->fetchAll();
    }

    public function save(array $data): void
    {
        if (!empty($data['id'])) {
            $stmt = $this->db->prepare('UPDATE projects SET name=:name, description=:description WHERE id=:id');
            $stmt->execute([
                'name' => $data['name'],
                'description' => $data['description'],
                'id' => $data['id'],
            ]);
            return;
        }

        $stmt = $this->db->prepare('INSERT INTO projects(name, description, created_at) VALUES (:name, :description, NOW())');
        $stmt->execute([
            'name' => $data['name'],
            'description' => $data['description'],
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM projects WHERE id=:id');
        $stmt->execute(['id' => $id]);
    }
}
