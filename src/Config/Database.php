<?php

namespace Src\Config;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $pdo = null;

    public static function conn(array $cfg): PDO
    {
        // Hanya membuat koneksi jika belum ada
        if (is_null(self::$pdo)) {
            $db_config = $cfg['db'];

            // Try-catch untuk menangani kegagalan koneksi
            try {
                self::$pdo = new PDO(
                    $db_config['dsn'],
                    $db_config['user'],
                    $db_config['pass'],
                    [
                        // Atur mode error ke Exception untuk penanganan error yang lebih baik
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        // Atur mode pengambilan default ke associative array
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
            } catch (PDOException $e) {
                // Dalam aplikasi nyata, ini harus dicatat (logged), bukan hanya di-die()
                die('Database connection failed: ' . $e->getMessage());
            }
        }

        return self::$pdo;
    }
}