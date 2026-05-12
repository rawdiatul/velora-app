<?php
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    die("Unauthorized");
}

$current_user_id = $_SESSION['user']['id'];

// Handle Friend Request Actions
if(isset($_POST['action'])){
    $target_id = mysqli_real_escape_string($conn, $_POST['target_id']);
    $action = $_POST['action'];

    if($action == 'add'){
        // Check if already friends or pending
        $check = mysqli_query($conn, "SELECT * FROM friends WHERE (sender_id='$current_user_id' AND receiver_id='$target_id') OR (sender_id='$target_id' AND receiver_id='$current_user_id')");
        if(mysqli_num_rows($check) == 0){
            mysqli_query($conn, "INSERT INTO friends (sender_id, receiver_id, status) VALUES ('$current_user_id', '$target_id', 'pending')");
            echo "success_sent";
        }
    } elseif($action == 'accept'){
        mysqli_query($conn, "UPDATE friends SET status='accepted' WHERE sender_id='$target_id' AND receiver_id='$current_user_id'");
        echo "success_accepted";
    } elseif($action == 'reject'){
        mysqli_query($conn, "DELETE FROM friends WHERE sender_id='$target_id' AND receiver_id='$current_user_id'");
        echo "success_rejected";
    }
    exit();
}

// Handle Search
if(isset($_GET['query'])){
    $query = mysqli_real_escape_string($conn, $_GET['query']);
    if(empty($query)){
        exit();
    }

    $users_query = mysqli_query($conn, "SELECT * FROM users WHERE (username LIKE '%$query%' OR email LIKE '%$query%') AND id != '$current_user_id' LIMIT 10");

    if(mysqli_num_rows($users_query) > 0){
        while($u = mysqli_fetch_assoc($users_query)){
            $target_id = $u['id'];
            // Check relationship status
            $rel_query = mysqli_query($conn, "SELECT * FROM friends WHERE (sender_id='$current_user_id' AND receiver_id='$target_id') OR (sender_id='$target_id' AND receiver_id='$current_user_id')");
            $rel = mysqli_fetch_assoc($rel_query);
            
            $status = "none";
            if($rel){
                if($rel['status'] == 'accepted'){
                    $status = 'friends';
                } elseif($rel['sender_id'] == $current_user_id){
                    $status = 'sent';
                } else {
                    $status = 'received';
                }
            }

            echo '
            <div class="user-search-item">
                <img src="'.($u['profile_picture'] ?? 'assets/img/default-avatar.png').'" class="avatar" style="width: 50px; height: 50px;">
                <div style="flex: 1;">
                    <h4 style="margin: 0; font-size: 15px;">'.htmlspecialchars($u['username']).'</h4>
                    <p style="margin: 0; font-size: 12px; color: var(--gray-dark);">'.htmlspecialchars($u['bio'] ?? 'Velora user').'</p>
                </div>
                <div>';
                
            if($status == 'none'){
                echo '<button class="btn btn-primary" style="padding: 8px 12px; font-size: 12px; width: auto; border-radius: 10px;" onclick="friendAction('.$target_id.', \'add\', this)">Tambah</button>';
            } elseif($status == 'sent'){
                echo '<span style="font-size: 12px; color: var(--soft-blue); font-weight: 600;">Pending</span>';
            } elseif($status == 'received'){
                echo '<button class="btn btn-primary" style="padding: 8px 12px; font-size: 12px; width: auto; border-radius: 10px;" onclick="friendAction('.$target_id.', \'accept\', this)">Terima</button>';
            } else {
                echo '<i class="ph-fill ph-check-circle" style="color: #2ecc71; font-size: 20px;"></i>';
            }

            echo '</div>
            </div>';
        }
    } else {
        echo '<p class="text-center" style="color: var(--soft-blue); margin-top: 20px;">Pengguna tidak ditemukan.</p>';
    }
}
?>
