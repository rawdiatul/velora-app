<?php
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['post_id'])){
    $post_id = mysqli_real_escape_string($conn, $_POST['post_id']);
    $reporter_id = $_SESSION['user']['id'];
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    $query = "INSERT INTO reports (reporter_id, post_id, reason) VALUES ('$reporter_id', '$post_id', '$reason')";
    
    if(mysqli_query($conn, $query)){
        // Redirect back with success message or just home
        header("Location: home.php?reported=success");
    } else {
        header("Location: home.php?reported=error");
    }
} else {
    header("Location: home.php");
}
?>
