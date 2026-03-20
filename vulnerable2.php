<?php
// Konfigurasi Koneksi Database
$conn = mysqli_connect("localhost", "root", "", "lab_cyber");

if (!$conn) {
    die("Koneksi Gagal.");
}

// Inisialisasi parameter input dengan validasi dasar
$id = isset($_GET['id']) ? $_GET['id'] : 0; 

// Implementasi Keamanan: Prepared Statements
// Penggunaan placeholder (?) untuk mencegah manipulasi query SQL
$stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");

// Parameter Binding: Mengatur tipe data sebagai integer ("i")
// Langkah ini berfungsi menetralisir input non-numerik (SQL Injection)
$stmt->bind_param("i", $id); 

$stmt->execute();
$result = $stmt->get_result();

// Render Antarmuka Pengguna
echo "<div style='font-family: Arial; padding: 20px; border: 2px solid #2ecc71; background: #ebfef2;'>";
echo "<h1 style='color: #27ae60;'>Lab Cyber - Versi Terproteksi ✅</h1>";

if ($result && $row = $result->fetch_assoc()) {
    echo "<p><strong>Username:</strong> " . $row['username'] . "</p>";
    echo "<p><strong>Email:</strong> " . $row['email'] . "</p>";
} else {
    echo "<p>Data tidak ditemukan atau format input tidak valid.</p>";
}

echo "</div>";

// Terminasi Statement dan Koneksi
$stmt->close();
$conn->close();
?>