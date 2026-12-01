# Praktikum 6 Pemrograman Web — Rumah Makan Arif

- **Nama:** Muhamad Samsul Arifin
- **NIM:** 2501020044
- **Mata Kuliah:** Pemrograman Web (Pertemuan 6)

## Akun Uji

- **Username:** `arif`
- **Password:** `arif123`

## Tantangan yang Dikerjakan

1. **Menampilkan Jumlah Item Berbeda** — Menampilkan total jenis menu berbeda yang sedang dipilih di halaman keranjang belanja menggunakan `count($keranjang)`.
2. **Otomatis Logout (15 Menit Tidak Aktif)** — Menyimpan waktu aktivitas terakhir pada `$_SESSION["aktivitas_terakhir"]` dan mengakhiri sesi secara otomatis apabila pengguna tidak aktif selama 15 menit.

## Fitur yang Diimplementasikan

- Personalisasi identitas toko dan katalog menu menjadi **Rumah Makan Arif**.
- Autentikasi login aman menggunakan `password_verify()`, `session_regenerate_id(true)`, serta cookie `ingat_username`.
- Proteksi halaman keranjang (`wajibLogin()`) sehingga hanya dapat diakses setelah pengguna login.
- Pengelolaan keranjang belanja (tambah, kurangi, hapus, kosongkan) dengan validasi stok, pola *Post/Redirect/Get* (PRG), dan *flash message*.

## Screenshot Pengujian

1. **Login Gagal**
   ![Login Gagal](screenshots/01-login-gagal.png)
2. **Keranjang Berisi**
   ![Keranjang Berisi](screenshots/02-keranjang-berisi.png)
3. **Stok Tidak Cukup**
   ![Stok Tidak Cukup](screenshots/03-stok-tidak-cukup.png)
4. **Cookie PHPSESSID di DevTools**
   ![Cookie PHPSESSID](screenshots/04-cookie-phpsessid.png)
