<?php
// Charge la classe qui gère l’accès au fichier JSON
require_once __DIR__ . '/../src/ReservationRepository.php';

class ReservationController
{
    public static function handleCreate(): array
    {
        // Récupère les valeurs envoyées par le formulaire
        $input = [
            'name'    => $_POST['name'] ?? '',
            'contact' => $_POST['contact'] ?? '',
            'date'    => $_POST['date'] ?? '',
            'time'    => $_POST['time'] ?? '',
            'guests'  => $_POST['guests'] ?? '',
            'notes'   => $_POST['notes'] ?? '',
        ];

        // Instancie le repository (gestion JSON)
        $repo = new ReservationRepository();

        // Enregistre la réservation et retourne résultat
        return $repo->createReservation($input);
    }

    public static function list(?string $status = null): array
    {
        // Récupère la liste des réservations (filtrées ou non)
        return (new ReservationRepository())->filterByStatus($status);
    }

    public static function updateStatus(int $id, string $status): ?array
    {
        // Met à jour uniquement le statut d’une réservation
        return (new ReservationRepository())->update($id, ['status' => $status]);
    }

    public static function delete(int $id): bool
    {
        // Supprime une réservation par son ID
        return (new ReservationRepository())->delete($id);
    }
}