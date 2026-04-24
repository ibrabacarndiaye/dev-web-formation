<?php
require_once __DIR__ . '/../src/ReservationRepository.php';

class ReservationController
{
    public static function handleCreate(): array
    {
        $input = [
            'name'    => $_POST['name'] ?? '',
            'contact' => $_POST['contact'] ?? '',
            'date'    => $_POST['date'] ?? '',
            'time'    => $_POST['time'] ?? '',
            'guests'  => $_POST['guests'] ?? '',
            'notes'   => $_POST['notes'] ?? '',
        ];

        $repo = new ReservationRepository();
        return $repo->createReservation($input);
    }

    public static function list(?string $status = null): array
    {
        return (new ReservationRepository())->filterByStatus($status);
    }

    public static function getAll(): array
    {
        return (new ReservationRepository())->all();
    }

    public static function updateStatus(int $id, string $status): ?array
    {
        return (new ReservationRepository())->update($id, ['status' => $status]);
    }

    public static function delete(int $id): bool
    {
        return (new ReservationRepository())->delete($id);
    }
}