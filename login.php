<?php
require __DIR__ . '/vendor/autoload.php';

use Kreait\Firebase\Factory;
use Kreait\Firebase\Auth;

$factory = (new Factory)->withServiceAccount(__DIR__ . '/firebase_credentials.json');
$auth = $factory->createAuth();

$email = "testuser@example.com";
$password = "Password123";

try {
    $singInResult = $auth->signInWithEmailAndPassword($email,$password);
    echo "Login successful! User ID: " . $singInResult->firebaseUserId();
}catch (Exception $e){
    echo "Login failed: " . $e->getMessage();
}

?>