<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT id, username, password FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Verifikasi password yang di-hash
        if (password_verify($password, $row['password'])) {
            // Set session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            
            // Redirect ke halaman Home.html
            header("Location: Home.html"); 
            exit();
        } else {
            echo "<script>alert('Password salah!'); window.location.href='index.html';</script>";
        }
    } else {
        echo "<script>alert('Email tidak ditemukan!'); window.location.href='index.html';</script>";
    }
    $stmt->close();
    $conn->close();
}
?>