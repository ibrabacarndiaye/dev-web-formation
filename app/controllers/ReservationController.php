<?php
require_once __DIR__ . '/../src/ReservationRepository.php';

/*Contrôleur  pour recevoir le POST du formulaire client et afficher un message */
class ReservationController
{
    public static function handleCreate(): array
    {
        // Récupération des champs du formulaire 
        $input = [
            'name'    => $_POST['full_name'] ?? '',
            'contact' => $_POST['contact'] ?? '',
            'date'    => $_POST['date'] ?? '',
            'time'    => $_POST['time'] ?? '',
            'guests'  => $_POST['guests'] ?? '',
            'notes'   => $_POST['notes'] ?? '',
        ];

        $repo = new ReservationRepository(__DIR__ . '/../../storage/reservations.json');
        $result = $repo->createReservation($input);

        return $result; // ['ok'=>bool, 'data'=>record] ou ['ok'=>false,'errors'=>...]
    }

    public static function list(?string $status = null): array
    {
        $repo = new ReservationRepository(__DIR__ . '/../../storage/reservations.json');
        return $repo->filterByStatus($status);
    }

    public static function updateStatus(int $id, string $status): ?array
    {
        $repo = new ReservationRepository(__DIR__ . '/../../storage/reservations.json');
        return $repo->updateStatus($id, $status);
    }

    public static function delete(int $id): bool
    {
        $repo = new ReservationRepository(__DIR__ . '/../../storage/reservations.json');
        return $repo->delete($id);
    }
}