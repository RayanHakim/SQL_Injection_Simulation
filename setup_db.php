<?php
$host = "localhost";
$user = "root";
$pass = "";

// 1. Koneksi awal ke MySQL
$conn = mysqli_connect($host, $user, $pass);
if (!$conn) { die("Koneksi gagal: " . mysqli_connect_error()); }

// 2. Buat Database
$sql = "CREATE DATABASE IF NOT EXISTS lab_cyber";
if (mysqli_query($conn, $sql)) {
    echo "Database 'lab_cyber' berhasil dibuat/sudah ada.<br>";
}

// 3. Pilih Database
mysqli_select_db($conn, "lab_cyber");

// 4. Buat Tabel Users
$table = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100)
)";

if (mysqli_query($conn, $table)) {
    echo "Tabel 'users' berhasil dibuat.<br>";
}

// 5. Isi Data Dummy (Hanya jika tabel kosong)
$check = mysqli_query($conn, "SELECT id FROM users");
if (mysqli_num_rows($check) == 0) {
    $insert = "INSERT INTO users (username, password, email) VALUES 
               ('admin', 'rahasia123', 'admin@cyber.com'),
               ('rayan', 'meongjaya', 'rayan@cyber.com')";
    mysqli_query($conn, $insert);
    echo "Data dummy berhasil dimasukkan.<br>";
}

echo "<strong>Setup Selesai! Silakan hapus file ini demi keamanan.</strong>";
mysqli_close($conn);
?>