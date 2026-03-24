<?php
// Charge la classe mère qui gère le JSON
require_once __DIR__ . '/../src/JsonRepository.php';

class ReservationRepository extends JsonRepository
{
    public function __construct(string $filePath = __DIR__ . '/../../storage/reservations.json')
    {
        // Initialise le chemin du fichier JSON
        parent::__construct($filePath);
    }

    // Vérifie que les données envoyées sont valides
    public function validate(array $data): array
    {
        $errors = [];

        // Vérifie le nom
        if (strlen(trim($data['name'] ?? '')) < 2)
            $errors['name'] = "Nom trop court.";

        // Vérifie le contact
        if (empty($data['contact']))
            $errors['contact'] = "Contact requis.";

        // Vérifie la date
        if (empty($data['date']))
            $errors['date'] = "Date requise.";

        // Vérifie l’heure
        if (empty($data['time']))
            $errors['time'] = "Heure requise.";

        // Vérifie le nombre de personnes
        if (empty($data['guests']))
            $errors['guests'] = "Nombre de personnes requis.";

        // Retourne : OK ou erreurs
        return [empty($errors), $errors];
    }

    // Crée une nouvelle réservation
    public function createReservation(array $input): array
    {
        // Valide les données du formulaire
        [$ok, $err] = $this->validate($input);
        if (!$ok) return ['ok' => false, 'errors' => $err];

        // Prépare la réservation (sans id → auto-géré dans JsonRepository)
        $record = [
            'name'       => trim($input['name']),
            'contact'    => trim($input['contact']),
            'date'       => $input['date'],
            'time'       => $input['time'],
            'guests'     => $input['guests'],
            'notes'      => trim($input['notes'] ?? ''),
            'status'     => 'pending',   // Statut par défaut
            'created_at' => date('c')    // Date ISO
        ];

        // Enregistre dans JSON (génère l'id automatiquement)
        return ['ok' => true, 'data' => $this->create($record)];
    }

    // Retourne les réservations selon un statut
    public function filterByStatus(?string $status): array
    {
        $all = $this->all(); // Récupère tout

        if (!$status || $status === "all")
            return $all;      // Si pas de filtre → tout

        // Filtre par statut
        return array_values(array_filter($all, fn($r) =>
            ($r['status'] ?? 'pending') === $status
        ));
    }
}