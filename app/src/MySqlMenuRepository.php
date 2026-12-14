<?php

require_once __DIR__ . '/DbConnection.php';

class MySqlMenuRepository
{
    public function all(): array
    {
        $pdo = DbConnection::get();
        $stmt = $pdo->query("SELECT * FROM menu ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $pdo = DbConnection::get();
        $stmt = $pdo->prepare("SELECT * FROM menu WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): array
    {
        $pdo = DbConnection::get();
        $stmt = $pdo->prepare("
            INSERT INTO menu (name, category, price, description, image, active, created_at)
            VALUES (:name, :category, :price, :description, :image, :active, NOW())
        ");
        $stmt->execute([
            'name' => $data['name'],
            'category' => $data['category'],
            'price' => $data['price'],
            'description' => $data['description'] ?? '',
            'image' => $data['image'] ?? null,
            'active' => $data['active'] ?? 1
        ]);
        $data['id'] = (int)$pdo->lastInsertId();
        return $data;
    }

    public function update(int $id, array $data): ?array
    {
        $pdo = DbConnection::get();
        $allowed = ['name', 'category', 'price', 'description', 'image', 'active'];
        $fields = [];
        $values = [];
        foreach ($data as $key => $value) {
            if (!in_array($key, $allowed, true)) {
                continue;
            }
            $fields[] = "$key = :$key";
            $values[$key] = $value;
        }
        if (!$fields) {
            return $this->find($id);
        }
        $values['id'] = $id;
        $sql = "UPDATE menu SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($values);
        return $this->find($id);
    }

    public function delete(int $id): bool
    {
        $pdo = DbConnection::get();
        $stmt = $pdo->prepare("DELETE FROM menu WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function nextId(): int
    {
        $pdo = DbConnection::get();
        $stmt = $pdo->query("SELECT MAX(id) as max_id FROM menu");
        $result = $stmt->fetch();
        return ($result['max_id'] ?? 0) + 1;
    }
}
