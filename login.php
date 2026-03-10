<?php
require 'firebase_config.php';

session_start();

// Ambil data dari form
$email = $_POST["email"];
$password = $_POST["password"];

try {
    // Login dengan Firebase Authentication
    $user = $auth->getUserByEmail($email);

    // Cek apakah email sudah diverifikasi
    if (!$user->emailVerified) {
        echo "<script>alert('Email belum diverifikasi. Silakan cek email Anda.'); window.location.href='login.php';</script>";
        exit();
    }

    // Ambil data user dari Firebase Realtime Database
    $userData = $database->getReference('users/' . md5($email))->getValue();

    if ($userData && isset($userData['is_verified']) && $userData['is_verified'] == true) {
        // Simpan sesi login
        $_SESSION['user'] = $email;
        echo "<script>alert('Login berhasil!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "<script>alert('Email belum diverifikasi di database.'); window.location.href='login.php';</script>";
    }
} catch (\Kreait\Firebase\Exception\AuthException $e) {
    echo "Error: " . $e->getMessage();
}
?>
