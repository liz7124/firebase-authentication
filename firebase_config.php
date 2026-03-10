<?php
require __DIR__ . '/vendor/autoload.php';

use Kreait\Firebase\Factory;
use Kreait\Firebase\Auth;
use Kreait\Firebase\Database;

// Konfigurasi Firebase (Ganti dengan file JSON yang diunduh dari Firebase)
$factory = (new Factory)
    ->withServiceAccount(__DIR__ . '/firebase_credentials.json') // Ganti dengan file JSON Firebase Anda
    ->withDatabaseUri('https://cloud-computing-24dd9-default-rtdb.asia-southeast1.firebasedatabase.app/'); // Ganti dengan URL database Anda

//https://test-case-authentication-default-rtdb.asia-southeast1.firebasedatabase.app
$database = $factory->createDatabase();
$auth = $factory->createAuth();
?>
