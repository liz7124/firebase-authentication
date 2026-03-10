<?php
require __DIR__ . '/vendor/autoload.php';

use Kreait\Firebase\Factory;
use Kreait\Firebase\Auth;

$factory = (new Factory)->withServiceAccount(__DIR__ . '/firebase_credentials.json');
$auth = $factory->createAuth();

//Dummy data
$email = "testuser@example.com";
$password = "Password123";

try {
    $user = $auth->createUserWithEmailAndPassword($email,$password);
    echo "User registered successfully: " . $user->uid;
}catch (Exception $e){
    echo "Error: " . $e->getMessage();
}
?>