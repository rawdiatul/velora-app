<?php 
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$user_id = $user['id'];

if(!isset($_GET['user_id'])){
    header("Location: messages.php");
    exit();
}

$receiver_id = mysqli_real_escape_string($conn, $_GET['user_id']);

// Fetch receiver info
$receiver_query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$receiver_id'");
$receiver = mysqli_fetch_assoc($receiver_query);

if(!$receiver){
    header("Location: messages.php");
    exit();
}

// Handle Send Message
if(isset($_POST['send'])){
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    if(!empty($message)){
        mysqli_query($conn, "INSERT INTO chats (sender_id, receiver_id, message) VALUES ('$user_id', '$receiver_id', '$message')");
    }
    header("Location: message_detail.php?user_id=$receiver_id");
    exit();
}

// Fetch messages
$messages_query = mysqli_query($conn, "
    SELECT * FROM chats 
    WHERE (sender_id = '$user_id' AND receiver_id = '$receiver_id') 
    OR (sender_id = '$receiver_id' AND receiver_id = '$user_id') 
    ORDER BY created_at ASC
");

include 'includes/header.php'; 
?>

<div class="app-container" style="display: flex; flex-direction: column; height: 100vh; padding: 0;">
    <!-- Chat Header -->
    <header class="flex-between" style="padding: 15px 20px; background: var(--white); border-bottom: 1px solid var(--soft-neutral); z-index: 10;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <i class="ph ph-arrow-left" style="font-size: 24px; color: var(--primary-blue); cursor: pointer;" onclick="window.location.href='messages.php'"></i>
            <div class="avatar" style="width: 40px; height: 40px; background: <?php echo $receiver['profile_picture'] ? 'url('.$receiver['profile_picture'].')' : '#BAD6EB'; ?>; background-size: cover;"></div>
            <div>
                <h4 style="font-size: 16px; font-weight: 600;"><?php echo htmlspecialchars($receiver['username']); ?></h4>
                <span style="font-size: 12px; color: #2ecc71;">Online</span>
            </div>
        </div>
        <i class="ph ph-phone" style="font-size: 24px; color: var(--primary-blue);"></i>
    </header>

    <!-- Messages Area -->
    <div style="flex: 1; overflow-y: auto; padding: 20px; display: flex; flex-direction: column; gap: 15px; background: #f8fafc;">
        <?php if(mysqli_num_rows($messages_query) > 0): ?>
            <?php while($msg = mysqli_fetch_assoc($messages_query)): ?>
                <?php if($msg['sender_id'] == $user_id): ?>
                    <!-- Sent Message -->
                    <div style="align-self: flex-end; max-width: 80%; background: var(--primary-blue); color: var(--white); padding: 12px 16px; border-radius: 18px 18px 2px 18px; box-shadow: 0 4px 12px rgba(51, 78, 172, 0.15);">
                        <p style="font-size: 14px;"><?php echo htmlspecialchars($msg['message']); ?></p>
                        <span style="font-size: 10px; opacity: 0.8; display: block; text-align: right; margin-top: 4px;"><?php echo date('H:i', strtotime($msg['created_at'])); ?></span>
                    </div>
                <?php else: ?>
                    <!-- Received Message -->
                    <div style="align-self: flex-start; max-width: 80%; background: var(--white); color: var(--dark-navy); padding: 12px 16px; border-radius: 18px 18px 18px 2px; box-shadow: 0 4px 12px var(--shadow);">
                        <p style="font-size: 14px;"><?php echo htmlspecialchars($msg['message']); ?></p>
                        <span style="font-size: 10px; color: var(--soft-blue); display: block; margin-top: 4px;"><?php echo date('H:i', strtotime($msg['created_at'])); ?></span>
                    </div>
                <?php endif; ?>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="text-center; margin: auto; color: var(--soft-blue);">
                <p>Belum ada pesan. Sapa <?php echo htmlspecialchars($receiver['username']); ?>! 👋</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Input Area -->
    <div style="padding: 15px 20px; background: var(--white); border-top: 1px solid var(--soft-neutral);">
        <form action="" method="POST" style="display: flex; gap: 12px; align-items: center;">
            <div style="flex: 1; position: relative;">
                <input type="text" name="message" class="input-field" style="background: var(--soft-neutral); border: none; padding-right: 45px;" placeholder="Ketik pesan..." required autofocus autocomplete="off">
                <i class="ph ph-smiley" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: var(--soft-blue); font-size: 20px;"></i>
            </div>
            <button type="submit" name="send" style="width: 45px; height: 45px; background: var(--primary-blue); border-radius: 50%; border: none; color: var(--white); display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(51, 78, 172, 0.3);">
                <i class="ph ph-paper-plane-right" style="font-size: 22px;"></i>
            </button>
        </form>
    </div>
</div>

<script src="assets/js/main.js"></script>
<script>
    // Scroll to bottom
    const messagesArea = document.querySelector('div[style*="flex: 1; overflow-y: auto;"]');
    messagesArea.scrollTop = messagesArea.scrollHeight;
</script>
</body>
</html>
