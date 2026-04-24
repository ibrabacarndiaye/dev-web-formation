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
        else {
            // Empêcher les dates passées
            $selectedDate = strtotime($data['date']);
            $today = strtotime(date('Y-m-d'));
            if ($selectedDate < $today) {
                $errors['date'] = "Vous ne pouvez pas réserver une date passée.";
            }
        }

        // Vérifie l'heure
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
        $result = $this->create($record);

        // Envoie l'email de confirmation
        $this->sendConfirmationEmail($record);

        return ['ok' => true, 'data' => $result];
    }

    // Envoie un email de confirmation
    private function sendConfirmationEmail(array $reservation): bool
    {
        $to = $reservation['contact'];
        $subject = "Confirmation de votre réservation - EasyFood";

        $message = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
</head>
<body style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;'>
    <div style='background: linear-gradient(135deg, #e63946, #1d3557); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0;'>
        <h1 style='margin: 0;'>🍽️ EasyFood</h1>
        <p style='margin: 5px 0 0; opacity: 0.9;'>Confirmation de réservation</p>
    </div>

    <div style='background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px;'>
        <h2 style='color: #1d3557; margin-top: 0;'>Bonjour {$reservation['name']},</h2>

        <p style='color: #333; line-height: 1.6;'>
            Nous avons bien reçu votre demande de réservation !
        </p>

        <div style='background: white; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #e63946;'>
            <h3 style='color: #e63946; margin-top: 0;'>📅 Détails de votre réservation</h3>
            <p style='margin: 8px 0;'><strong>Date :</strong> {$reservation['date']}</p>
            <p style='margin: 8px 0;'><strong>Heure :</strong> {$reservation['time']}</p>
            <p style='margin: 8px 0;'><strong>Nombre de personnes :</strong> {$reservation['guests']}</p>
            " . (!empty($reservation['notes']) ? "<p style='margin: 8px 0;'><strong>Notes :</strong> {$reservation['notes']}</p>" : "") . "
        </div>

        <p style='color: #666; font-size: 14px;'>
            Votre réservation est en attente de confirmation.
            Nous vous contacterons très bientôt pour confirmer votre table.
        </p>

        <p style='color: #333;'>
            À très bientôt !<br>
            <strong>L'équipe EasyFood</strong>
        </p>
    </div>

    <div style='text-align: center; padding: 20px; color: #999; font-size: 12px;'>
        <p>Cet email a été envoyé automatiquement par EasyFood Reservation</p>
    </div>
</body>
</html>";

        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: EasyFood <noreply@easyfood.com>'
        ];

        return mail($to, $subject, $message, implode("\r\n", $headers));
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