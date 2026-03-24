<?php

class JsonRepository
{
    protected string $filePath;

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;

        if (!file_exists($this->filePath)) {
            $dir = dirname($this->filePath);
            if (!is_dir($dir)) mkdir($dir, 0775, true);
            file_put_contents($this->filePath, "[]");
        }
    }

    public function all(): array
    {
        $json = file_get_contents($this->filePath);
        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }

    public function nextId(array $all): int
    {
        if (empty($all)) return 1;
        return max(array_column($all, 'id')) + 1;
    }

    public function create(array $attributes): array
    {
        $all = $this->all();
        $attributes['id'] = $this->nextId($all);
        $all[] = $attributes;
        $this->writeAll($all);
        return $attributes;
    }

    public function update(int $id, array $attributes): ?array
    {
        $all = $this->all();
        foreach ($all as $i => $row) {
            if ($row['id'] == $id) {
                $all[$i] = array_merge($row, $attributes, ['id' => $id]);
                $this->writeAll($all);
                return $all[$i];
            }
        }
        return null;
    }

    public function delete(int $id): bool
    {
        $all = $this->all();
        $before = count($all);

        $all = array_values(array_filter($all, fn($r) => $r['id'] != $id));

        if (count($all) != $before) {
            $this->writeAll($all);
            return true;
        }
        return false;
    }

    protected function writeAll(array $all): void
    {
        file_put_contents(
            $this->filePath,
            json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}