<?php
// Konfigurasi Koneksi Database
// Host: Localhost / Laragon
$host = "localhost";
$user = "root";
$pass = "";
$db   = "lab_cyber";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

// Vulnerability: Pengambilan input langsung dari parameter GET 
// tanpa proses sanitasi atau validasi.
$id = $_GET['id']; 

// SQL Injection Point: Penggabungan variabel ($id) secara langsung 
// ke dalam query memungkinkan manipulasi logika SQL.
$sql = "SELECT username, email FROM users WHERE id = $id";
$result = mysqli_query($conn, $sql);

// Render Antarmuka Pengguna
echo "<div style='font-family: Arial; max-width: 600px; margin: 20px auto; padding: 20px; border: 2px solid #D4AF37; background: #1a120b; color: #FAF5E6;'>";
echo "<h1 style='color: #D4AF37; border-bottom: 1px solid #D4AF37;'>Lab Cyber - Profil Pengguna</h1>";

if ($result) {
    $row = mysqli_fetch_assoc($result);
    if ($row) {
        echo "<p><strong>Username:</strong> " . $row['username'] . "</p>";
        echo "<p><strong>Email:</strong> " . $row['email'] . "</p>";
    } else {
        echo "<p style='color: #888;'>User ID tidak ditemukan.</p>";
    }
} else {
    // Information Disclosure: Menampilkan error database secara eksplisit 
    // memudahkan proses reconnaissance oleh pihak luar.
    echo "<div style='color: #ff4d4d; border: 1px solid #ff4d4d; padding: 10px;'>";
    echo "<strong>MySQL Error Detected:</strong><br>" . mysqli_error($conn);
    echo "</div>";
}

echo "</div>";
?>