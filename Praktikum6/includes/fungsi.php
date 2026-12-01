<?php

// ===
// FUNGSI UMUM & PERHITUNGAN
// ============

function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

function formatRupiah(int $angka): string
{
    return "Rp " . number_format($angka, 0, ',', '.');
}

function hargaSetelahDiskon(int $harga, int $diskon): int
{
    return (int) round($harga - ($harga * $diskon / 100));
}

function diskonBelanja(int $totalBelanja): int
{
    if ($totalBelanja >= 50000) {
        return (int) round($totalBelanja * 0.10);
    }
    return 0;
}

// ===
// FUNGSI SESSION
// ============

// Pindah ke halaman lain, lalu hentikan skrip
function pindahKe(string $alamat): void
{
    header("Location: $alamat");
    exit;
}

// Menyimpan pesan sekali tampil (flash message)
function aturFlash(string $pesan, string $jenis = "sukses"): void
{
    $_SESSION["flash"] = ["pesan" => $pesan, "jenis" => $jenis];
}

// Mengambil pesan sekali tampil, lalu menghapusnya
function ambilFlash(): ?array
{
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $flash;
}

// Halaman yang memanggil fungsi ini hanya bisa dibuka setelah login
function wajibLogin(): void
{
    if (!isset($_SESSION["pengguna"])) {
        aturFlash("Silakan login terlebih dahulu.", "gagal");
        pindahKe("login.php");
    }
}

// Menghitung jumlah seluruh barang di keranjang
function jumlahDiKeranjang(): int
{
    return array_sum($_SESSION["keranjang"] ?? []);
}