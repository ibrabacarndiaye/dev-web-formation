<?php

require_once __DIR__ . '/DbConnection.php';

class MySqlReservationRepository
{
    public function all(): array
    {
        $pdo = DbConnection::get();
        $stmt = $pdo->query("SELECT * FROM reservations ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $pdo = DbConnection::get();
        $stmt = $pdo->prepare("SELECT * FROM reservations WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): array
    {
        $pdo = DbConnection::get();
        $stmt = $pdo->prepare("
            INSERT INTO reservations (user_id, name, contact, date, time, guests, notes, status, created_at)
            VALUES (:user_id, :name, :contact, :date, :time, :guests, :notes, :status, NOW())
        ");
        $stmt->execute([
            'user_id' => $data['user_id'] ?? null,
            'name' => $data['name'],
            'contact' => $data['contact'],
            'date' => $data['date'],
            'time' => $data['time'],
            'guests' => $data['guests'],
            'notes' => $data['notes'] ?? '',
            'status' => $data['status'] ?? 'pending'
        ]);
        $data['id'] = (int)$pdo->lastInsertId();
        return $data;
    }

    public function update(int $id, array $data): ?array
    {
        $pdo = DbConnection::get();
        $allowed = ['user_id', 'name', 'contact', 'date', 'time', 'guests', 'notes', 'status'];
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
        $sql = "UPDATE reservations SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($values);
        return $this->find($id);
    }

    public function delete(int $id): bool
    {
        $pdo = DbConnection::get();
        $stmt = $pdo->prepare("DELETE FROM reservations WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function filterByStatus(?string $status): array
    {
        $pdo = DbConnection::get();
        if (!$status || $status === 'all') {
            return $this->all();
        }
        $stmt = $pdo->prepare("SELECT * FROM reservations WHERE status = ? ORDER BY id DESC");
        $stmt->execute([$status]);
        return $stmt->fetchAll();
    }

    public function findByUserId(int $userId): array
    {
        $pdo = DbConnection::get();
        $stmt = $pdo->prepare("SELECT * FROM reservations WHERE user_id = ? ORDER BY date DESC, time DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function validate(array $data): array
    {
        $errors = [];

        if (empty($data['date']))
            $errors['date'] = "Date requise.";
        else {
            $selectedDate = strtotime($data['date']);
            $today = strtotime(date('Y-m-d'));
            if ($selectedDate < $today) {
                $errors['date'] = "Vous ne pouvez pas réserver une date passée.";
            }
        }

        if (empty($data['time']))
            $errors['time'] = "Heure requise.";

        if (empty($data['guests']))
            $errors['guests'] = "Nombre de personnes requis.";

        return [empty($errors), $errors];
    }
}
