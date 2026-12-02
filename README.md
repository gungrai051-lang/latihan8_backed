# Latihan 8 backed – Session, Cookie, RBAC & CRUD

- **Nama:** Anak Agung Gde Rai Giri Nata
- **NIM:** 250030632
- **Kelas:** BA253

## Cara Menjalankan Project
1. Ekstrak folder project ke direktori `C:\laragon\www`.
2. Jalankan Apache dan MySQL melalui Laragon.
3. Buka phpMyAdmin, buat database `db_latihan_8_backed`, lalu import file `db_latihan_8_backed.sql`.
4. Pastikan konfigurasi database pada `koneksi.php` sudah sesuai.
5. Jalankan `buat_user.php` satu kali untuk membuat akun pengujian.
6. Buka `http://localhost/latihan_8_backed/` melalui browser.

## Akun Uji Coba (Password semua akun: `latihan123`)
- **Admin (`Junkk`):** Melihat, menambah, mengedit, dan menghapus produk.
- **Editor (`Raditss`):** Melihat, menambah, dan mengedit produk.
- **Viewer (`Subagiaa`):** Hanya dapat melihat data produk.

## Materi yang Dikerjakan
- Login dan logout menggunakan session.
- Pengelolaan session dan cookie.
- Proteksi halaman menggunakan RBAC.
- CRUD data produk.
- Keranjang dan counter menggunakan session.
- Persetujuan cookie dan pengaturan tema.
- Idle timeout 2 menit.
- Keamanan session dan validasi input.