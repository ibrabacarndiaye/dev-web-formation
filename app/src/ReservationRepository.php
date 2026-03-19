<?php
require_once __DIR__ . '/JsonRepository.php';

class ReservationRepository extends JsonRepository
{
    public function __construct(string $filePath = __DIR__ . '/../../storage/reservations.json')
    {
        parent::__construct($filePath);
    }

    /*Valide les données minimales d'une réservation.*/
    public function validate(array $data): array
    {
        $errors = [];

        // Nom
        $name = trim($data['name'] ?? '');
        if (mb_strlen($name) < 2) {
            $errors['name'] = "Le nom est trop court (min 2 caractères).";
        }

        // Contact (email OU téléphone)
        $contact = trim($data['contact'] ?? '');
        $isEmail = filter_var($contact, FILTER_VALIDATE_EMAIL);
        $isPhone = preg_match('/^[0-9 +().-]{7,}$/', $contact);
        if (!$isEmail && !$isPhone) {
            $errors['contact'] = "Veuillez fournir un email ou un téléphone valide.";
        }

        // Date / Heure
        if (empty($data['date'])) {
            $errors['date'] = "Date requise.";
        }
        if (empty($data['time'])) {
            $errors['time'] = "Heure requise.";
        }

        // Guests
        $guests = (string)($data['guests'] ?? '');
        if ($guests === '') {
            $errors['guests'] = "Veuillez indiquer le nombre de personnes.";
        }

        return [empty($errors), $errors];
    }

    /*Créer une réservation avec statut par défaut 'pending'*/
    public function createReservation(array $input): array
    {
        [$ok, $errors] = $this->validate($input);
        if (!$ok) {
            return ['ok' => false, 'errors' => $errors];
        }

        $record = [
            'name'    => trim($input['name']),
            'contact' => trim($input['contact']),
            'date'    => $input['date'],
            'time'    => $input['time'],
            'guests'  => $input['guests'],
            'notes'   => trim($input['notes'] ?? ''),
            'status'  => 'pending',
            'created_at' => date('c'), // ISO 8601
        ];

        $created = $this->create($record);

        return ['ok' => true, 'data' => $created];
    }

    /* Modifier le statut ('pending' | 'confirmed' | 'cancelled')*/
    public function updateStatus(int $id, string $status): ?array
    {
        $allowed = ['pending', 'confirmed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            return null;
        }
        return $this->update($id, ['status' => $status]);
    }

    /*Filtrer par statut */
    public function filterByStatus(?string $status): array
    {
        $all = $this->all();
        if (!$status || $status === 'all') {
            return $all;
        }
        return array_values(array_filter($all, fn($r) => ($r['status'] ?? 'pending') === $status));
    }
}