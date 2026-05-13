<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "velora_db"
);

if(!$conn){
    die("Koneksi database gagal!");
}

?>