<?php

require_once __DIR__ . '/../config/database.php';

class DbConnection
{
    public static function get(): PDO
    {
        return db();
    }

    public static function reset(): void
    {
        db(true);
    }
}
