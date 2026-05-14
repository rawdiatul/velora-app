<?php

// Deteksi apakah sedang di localhost, hosting, atau CLI
$is_local = (php_sapi_name() === 'cli') || 
            (isset($_SERVER['SERVER_NAME']) && ($_SERVER['SERVER_NAME'] == 'localhost' || $_SERVER['REMOTE_ADDR'] == '127.0.0.1' || $_SERVER['REMOTE_ADDR'] == '::1'));

if ($is_local) {
    // KONFIGURASI LOCAL (XAMPP)
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "velora_db";
} else {
    // KONFIGURASI INFINITYFREE (PRODUCTION)
    $host = "sql109.infinityfree.com";
    $user = "if0_41912130";
    $pass = "rawdiatul1414";
    $db   = "if0_41912130_velora_db";
}

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("Koneksi database gagal! Pastikan MySQL di XAMPP sudah aktif.");
}

?>
