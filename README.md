# Simulasi dan Mitigasi SQL Injection (Localhost Lab)

Proyek ini merupakan laboratorium sederhana untuk mendemonstrasikan kerentanan SQL Injection pada aplikasi berbasis PHP dan cara melakukan mitigasi menggunakan Prepared Statements.

## Struktur Proyek

1. setup_db.php: Skrip untuk inisialisasi database dan tabel contoh.
2. vulnerable.php: Implementasi kode yang rentan terhadap serangan SQL Injection.
3. vulnerable2.php: Implementasi kode yang telah diproteksi menggunakan Prepared Statements.
4. SQL_Injection_Simulator.py: Alat audit otomatis untuk mendeteksi celah.
5. SQL_Injection_Simulator2.py: Alat pengujian untuk verifikasi keamanan.

## Prasyarat Sistem

- Web Server: Laragon / XAMPP (PHP 7.4 atau lebih baru).
- Database: MySQL / MariaDB.
- Python: Versi 3.x (dengan library requests).

## Cara Penggunaan

1. Persiapan Database: Jalankan setup_db.php melalui browser.
2. Pengujian Manual: Akses URL target dan tambahkan karakter petik tunggal.
3. Audit Otomatis: Jalankan script Python melalui terminal.

## Disclaimer

Proyek ini dibuat untuk tujuan edukasi. Penulis tidak bertanggung jawab atas penyalahgunaan informasi ini.
