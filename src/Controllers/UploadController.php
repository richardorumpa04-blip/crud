<?php

namespace Src\Controllers;

use Src\Helpers\Response; // Asumsi namespace Response
use Exception; // Tambahkan use Exception untuk penanganan kesalahan yang lebih baik

class UploadController extends BaseController
{
    /**
     * Menangani proses upload file (disimpan ke direktori 'uploads').
     *
     * @return mixed
     */
    public function store()
    {
        // 1. Validasi Header (Content-Type)
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        if (str_contains($contentType, 'application/json')) {
            // Seharusnya menggunakan multipart/form-data untuk upload file.
            return $this->error(415, 'Use multipart/form-data for upload');
        }

        // 2. Validasi File Ada
        if (empty($_FILES['file'])) {
            return $this->error(422, 'file is required');
        }

        // Ambil array file
        $file = $_FILES['file'];

        // 3. Validasi Kesalahan Upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            // Bisa menggunakan switch case untuk pesan error yang lebih spesifik jika perlu
            return $this->error(400, 'Upload error: ' . $file['error']);
        }

        // 4. Validasi Ukuran File (Max 2MB)
        $maxSize = 2 * 1024 * 1024; // 2MB
        if ($file['size'] > $maxSize) {
            return $this->error(422, 'Max file size is 2MB');
        }

        // 5. Validasi Tipe MIME Sebenarnya
        try {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
        } catch (Exception $e) {
            return $this->error(500, 'Failed to determine file type');
        }
        
        // Daftar tipe MIME yang diizinkan dan ekstensi terkait
        $allowed = [
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            'application/pdf' => 'pdf'
        ];
        
        if (!isset($allowed[$mime])) {
            return $this->error(422, 'Invalid file type. Only PNG, JPG, and PDF are allowed.');
        }

        // 6. Penamaan File dan Path Tujuan
        $extension = $allowed[$mime];
        
        // Hasilkan nama file unik (misalnya 16 karakter hex + ekstensi)
        try {
            $name = bin2hex(random_bytes(8)) . '.' . $extension;
        } catch (Exception $e) {
             return $this->error(500, 'Failed to generate unique filename');
        }
        
        // Tentukan path tujuan menggunakan konstanta magis yang benar
        $dest = __DIR__ . '/../../uploads/' . $name;

        // 7. Pindahkan File
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            // Pastikan direktori 'uploads' sudah ada dan memiliki izin tulis
            return $this->error(500, 'Failed to save file on the server');
        }

        // 8. Respon Sukses
        return $this->ok(['path' => "/uploads/$name"], 201);
    }
}