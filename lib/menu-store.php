<?php
define('MENU_JSON', __DIR__ . '/../data/menu.json');

/**
 * Charger le menu (tableau).
 */
function menu_load(): array {
    if (!file_exists(MENU_JSON)) {
        return [];
    }
    $raw = file_get_contents(MENU_JSON);
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

/**
 * Sauvegarder le menu.
 */
function menu_save(array $items): bool {
    $fp = fopen(MENU_JSON, 'c+');
    if (!$fp) return false;

    if (!flock($fp, LOCK_EX)) {
        fclose($fp);
        return false;
    }

    ftruncate($fp, 0);
    rewind($fp);
    $ok = fwrite($fp, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);

    return $ok !== false;
}

/**
 * Générer un nouvel ID.
 */
function menu_next_id(array $items): int {
    $max = 0;
    foreach ($items as $it) {
        if (isset($it['id']) && $it['id'] > $max) {
            $max = $it['id'];
        }
    }
    return $max + 1;
}

/**
 * Valider un plat envoyé depuis l'admin.
 * Retourne [ok, errors, cleanData]
 */
function menu_validate(array $post): array {
    $errors = [];
    $clean  = [];

    // Nom
    $name = trim($post['name'] ?? '');
    if ($name === '') {
        $errors['name'] = "Veuillez entrer un nom de plat.";
    } else {
        $clean['name'] = $name;
    }

    // Catégorie
    $cat = trim($post['category'] ?? '');
    if ($cat === '') {
        $errors['category'] = "Veuillez indiquer une catégorie.";
    } else {
        $clean['category'] = $cat;
    }

    // Prix
    $priceRaw = str_replace(',', '.', trim($post['price'] ?? ''));
    if ($priceRaw === '' || !is_numeric($priceRaw)) {
        $errors['price'] = "Veuillez entrer un prix valide.";
    } else {
        $clean['price'] = round((float)$priceRaw, 2);
    }

    // Description
    $clean['description'] = trim($post['description'] ?? '');

    // Image 
    $img = trim($post['image'] ?? '');
    if ($img !== '') {
        $clean['image'] = $img;
    }

    // Actif ?
    $clean['active'] = isset($post['active']);

    return [empty($errors), $errors, $clean];
}