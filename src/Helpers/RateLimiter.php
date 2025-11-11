<?php

namespace Src\Helpers;

class RateLimiter
{
    /**
     * Memeriksa dan membatasi jumlah permintaan berdasarkan kunci, batas maksimum, dan jendela waktu.
     *
     * @param string $key Kunci unik untuk batasan laju (misalnya, IP pengguna atau ID).
     * @param int $max Jumlah maksimum hit yang diizinkan dalam jendela waktu.
     * @param int $window Jendela waktu dalam detik (misalnya, 60 detik).
     * @return bool True jika permintaan diizinkan, False jika batas telah tercapai.
     */
    public static function check(string $key, int $max = 60, int $window = 60): bool
    {
        // Tentukan path file log
        // Menggunakan __DIR__ untuk path yang lebih portabel dan aman.
        $file = __DIR__ . '/../../logs/ratelimit_' . md5($key) . '.txt';
        $now = time();
        $hits = [];

        // 1. Baca dan filter hit yang kedaluwarsa
        if (file_exists($file)) {
            // Baca konten, hapus spasi, pecah berdasarkan baris baru, konversi ke integer
            $file_contents = file_get_contents($file);
            if ($file_contents !== false) {
                $hits = array_filter(
                    array_map('intval', explode("\n", trim($file_contents))),
                    fn($t) => $t > $now - $window // Filter hanya hit yang masih dalam jendela waktu
                );
            }
        }

        // 2. Periksa batas maksimum
        if (count($hits) >= $max) {
            return false; // Batas tercapai
        }

        // 3. Tambahkan hit baru dan simpan ke file
        $hits[] = $now;
        
        // Simpan hanya timestamp yang masih valid
        file_put_contents($file, implode("\n", $hits));

        return true; // Diizinkan
    }
}