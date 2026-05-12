<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "viora_db"
);

if(!$conn){
    die("Koneksi database gagal!");
}

?>