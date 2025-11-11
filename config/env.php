<?php

return [
    'db' => [
        // Ubah sesuai konfigurasi database Anda
        'dsn' => 'mysql:host=127.0.0.1;dbname=apiphp;charset=utf8mb4',
        'user' => 'root', // Ganti dengan user DB Anda
        'pass' => '', // Ganti dengan password DB Anda
    ],

    'app' => [
        'env' => 'local',
        'debug' => true,
        // Pastikan 'api-php-native/public/' sesuai dengan path server lokal Anda
        'base_url' => 'http://localhost/api-php-native/public/', 
        'jwt_secret' => 'CHANGE_ME_TO_A_LONG_RANDOM_SECRET_>=32_chars',
        'allowed_origins' => ['http://localhost:3000', 'http://localhost'],
    ],
];