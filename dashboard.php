<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}

echo "<h2>Selamat datang, " . $_SESSION['user'] . "!</h2>";
echo "<a href='logout.php'>Logout</a>";
?>
