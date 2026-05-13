<?php

$conn = mysqli_connect(
    "sql109.infinityfree.com", // Hostname dari gambar kamu
    "if0_41912130",           // Username dari gambar kamu
    "rawdiatul1414",    // GANTI INI dengan Password login InfinityFree kamu
    "if0_41912130_velora_db"   // Nama Database dari gambar kamu
);

if(!$conn){
    die("Koneksi database gagal!");
}

?>
