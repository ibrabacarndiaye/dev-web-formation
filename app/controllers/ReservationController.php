<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/MySqlReservationRepository.php';

class ReservationController
{
    public static function handleCreate(): array
    {
        if (!isset($_SESSION['user']['id'])) {
            return ['ok' => false, 'errors' => ['general' => 'Vous devez être connecté']];
        }

        $userId = (int)$_SESSION['user']['id'];
        $pdo = DbConnection::get();
        $stmt = $pdo->prepare("SELECT name, email FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user) {
            return ['ok' => false, 'errors' => ['general' => 'Utilisateur introuvable']];
        }

        $input = [
            'date'    => $_POST['date'] ?? '',
            'time'    => $_POST['time'] ?? '',
            'guests'  => $_POST['guests'] ?? '',
            'notes'   => $_POST['notes'] ?? '',
        ];

        $repo = new MySqlReservationRepository();
        [$ok, $errors] = $repo->validate($input);
        if (!$ok) return ['ok' => false, 'errors' => $errors];

        $record = [
            'user_id' => $userId,
            'name'    => trim($user['name']),
            'contact' => trim($user['email']),
            'date'    => $input['date'],
            'time'    => $input['time'],
            'guests'  => $input['guests'],
            'notes'   => trim($input['notes'] ?? ''),
            'status'  => 'pending'
        ];

        $result = $repo->create($record);
        return ['ok' => true, 'data' => $result];
    }

    public static function list(?string $status = null): array
    {
        return (new MySqlReservationRepository())->filterByStatus($status);
    }

    public static function getAll(): array
    {
        return (new MySqlReservationRepository())->all();
    }

    public static function updateStatus(int $id, string $status): ?array
    {
        return (new MySqlReservationRepository())->update($id, ['status' => $status]);
    }

    public static function delete(int $id): bool
    {
        return (new MySqlReservationRepository())->delete($id);
    }
}
