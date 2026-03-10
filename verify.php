<?php
require 'firebase_config.php';

if (isset($_GET['email'])) {
    $email = $_GET['email'];

    try {
        // Ambil status terbaru dari Firebase Authentication
        //$auth->getUserByEmail($email);
        $user = $auth->getUserByEmail($email);

        if ($user->emailVerified) {
            // Update status di Firebase Realtime Database
            $database->getReference('users/' . md5($email) . '/is_verified')->set(true);

            echo "<script>alert('Email berhasil diverifikasi! Silakan login.');</script>";
        } else {
            echo "<script>alert('Email belum diverifikasi. Silakan cek email Anda.');</script>";
        }
    } catch (\Kreait\Firebase\Exception\AuthException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Email tidak ditemukan.";
}
?>
