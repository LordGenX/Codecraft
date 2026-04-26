<?php
$host = "sql100.infinityfree.com";
$user = "if0_40604097";
$pass = "bPpiMtbm4oAC2yj"; // Kosongkan jika menggunakan XAMPP default
$db   = "if0_40604097_codecraft";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>