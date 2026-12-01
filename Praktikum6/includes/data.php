<?php

$namaToko = "Rumah Makan Arif";

// Daftar produk toko (kode => detail produk)
$produk = [
    "NG01" => [
        "nama"   => "Nasi Goreng Spesial",
        "harga"  => 25000,
        "diskon" => 10,
        "stok"   => 5,
        "ikon"   => "🍛",
    ],
    "AB02" => [
        "nama"   => "Ayam Bakar Madu",
        "harga"  => 30000,
        "diskon" => 0,
        "stok"   => 4,
        "ikon"   => "🍗",
    ],
    "ST03" => [
        "nama"   => "Sate Ayam Madura",
        "harga"  => 28000,
        "diskon" => 5,
        "stok"   => 3,
        "ikon"   => "🍢",
    ],
    "ET04" => [
        "nama"   => "Es Teh Manis Jumbo",
        "harga"  => 8000,
        "diskon" => 0,
        "stok"   => 0,
        "ikon"   => "🧋",
    ],
];

// Data pengguna: password disimpan dalam bentuk HASH, bukan teks asli.
// Akun latihan: arifin / arifin123
$pengguna = [
    "arif" => [
        "nama"     => "Muhamad Samsul Arifin",
        "password" => '$2y$10$JMbw0SoDavmao5/qxEKrOe5kMFxQDuqPh2zs4dnLOgCIJRw/8SD7e',
    ],
];