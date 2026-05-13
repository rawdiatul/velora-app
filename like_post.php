<?php
session_start();
include 'config/database.php';

if(!isset($_SESSION['user']) || !isset($_POST['post_id'])){
    echo json_encode(['status' => 'error']);
    exit();
}

$user_id = $_SESSION['user']['id'];
$post_id = mysqli_real_escape_string($conn, $_POST['post_id']);

// Check if already liked
$check = mysqli_query($conn, "SELECT id FROM likes WHERE user_id = '$user_id' AND post_id = '$post_id'");

if(mysqli_num_rows($check) > 0){
    // Unlike
    mysqli_query($conn, "DELETE FROM likes WHERE user_id = '$user_id' AND post_id = '$post_id'");
    echo json_encode(['status' => 'unliked']);
} else {
    // Like
    mysqli_query($conn, "INSERT INTO likes (user_id, post_id) VALUES ('$user_id', '$post_id')");
    
    // Optional: Create notification for the post owner
    $post_owner_query = mysqli_query($conn, "SELECT user_id FROM posts WHERE id = '$post_id'");
    $post_owner = mysqli_fetch_assoc($post_owner_query)['user_id'];
    
    if($post_owner != $user_id){
        mysqli_query($conn, "INSERT INTO notifications (user_id, sender_id, type, reference_id) VALUES ('$post_owner', '$user_id', 'like', '$post_id')");
    }
    
    echo json_encode(['status' => 'liked']);
}
?>
