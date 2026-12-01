<?php

// File ini dipanggil PERTAMA KALI oleh setiap halaman.
session_start();
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/fungsi.php';


// Tantangan 5: Otomatis logout setelah 15 menit (900 detik) tidak aktif
if (isset($_SESSION["pengguna"])) {
    if (isset($_SESSION["aktivitas_terakhir"]) && (time() - $_SESSION["aktivitas_terakhir"]) > 900) {
        $_SESSION = [];
        session_destroy();
        session_start();
        aturFlash("Sesi berakhir karena tidak aktif selama 15 menit. Silakan login kembali.", "gagal");
        pindahKe("login.php");
    }
    $_SESSION["aktivitas_terakhir"] = time();
}