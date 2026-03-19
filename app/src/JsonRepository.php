<?php

class JsonRepository
{
    // Chemin du fichier JSON
    protected string $filePath;

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;

        // Si le fichier n'existe pas, on le crée avec un tableau vide
        if (!file_exists($this->filePath)) {
            // Assure l'existence du dossier
            $dir = dirname($this->filePath);
            if (!is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            file_put_contents($this->filePath, "[]");
        }
    }

    /*Lire tous les enregistrements */     
    public function all(): array
    {
        $json = @file_get_contents($this->filePath);
        if ($json === false || trim($json) === '') {
            return [];
        }

        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }

    /*Trouver un enregistrement par son id (int) ou null si absent*/
    public function find(int $id): ?array
    {
        foreach ($this->all() as $row) {
            if (isset($row['id']) && (int)$row['id'] === $id) {
                return $row;
            }
        }
        return null;
    }

    /*Créer un enregistrement, attribuer un id auto-incrémenté, retourner l'enregistrement créé */
    public function create(array $attributes): array
    {
        // On charge tout
        $all = $this->all();
        // Calcule un nouvel ID (incrimente + 1)
        $newId = $this->nextId($all);
        $attributes['id'] = $newId;        
        $all[] = $attributes;// On ajoute        
        $this->writeAll($all);// On persiste

        return $attributes;
    }

    /* Mettre à jour un enregistrement par id, retourner l'enregistrement mis à jour ou null si absent */
    public function update(int $id, array $attributes): ?array
    {
        $all = $this->all();
        $updated = null;

        foreach ($all as $i => $row) {
            if ((int)$row['id'] === $id) {
                // On fusionne: l'id reste inchangé
                $all[$i] = array_merge($row, $attributes, ['id' => $id]);
                $updated = $all[$i];
                break;
            }
        }

        if ($updated !== null) {
            $this->writeAll($all);
        }

        return $updated;
    }

    /*Supprimer un enregistrement par id. Retourne true si supprimé, false sinon */
    public function delete(int $id): bool
    {
        $all = $this->all();
        $originalCount = count($all);

        $all = array_values(array_filter($all, fn($row) => (int)$row['id'] !== $id));

        if (count($all) !== $originalCount) {
            $this->writeAll($all);
            return true;
        }
        return false;
    }

    /*Écrit le tableau complet dans le fichier JSON */
    protected function writeAll(array $all): void
    {
        // open file en écriture 
        $fp = fopen($this->filePath, 'c+');
        if ($fp === false) {
            throw new \RuntimeException("Impossible d'ouvrir le fichier JSON: {$this->filePath}");
        }
        // Verrou exclusif
        if (!flock($fp, LOCK_EX)) {
            fclose($fp);
            throw new \RuntimeException("Impossible de verrouiller le fichier JSON: {$this->filePath}");
        }

        // On lit le contenu actuel pour éviter des surprises si d'autres ont écrit
        ftruncate($fp, 0);
        rewind($fp);

        $json = json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        fwrite($fp, $json);
        fflush($fp); // force l'écriture
        flock($fp, LOCK_UN);
        fclose($fp);
    }

    /* Détermine le prochain ID disponible.*/
    protected function nextId(array $all): int
    {
        if (empty($all)) {
            return 1;
        }
        $max = 0;
        foreach ($all as $row) {
            $max = max($max, (int)($row['id'] ?? 0));
        }
        return $max + 1;
    }
}
