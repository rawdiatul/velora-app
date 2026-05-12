<?php 
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: communities.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$circle_id = mysqli_real_escape_string($conn, $_GET['id']);

// Fetch circle info
$circle_query = mysqli_query($conn, "SELECT * FROM circles WHERE id = '$circle_id'");
$circle = mysqli_fetch_assoc($circle_query);

if(!$circle){
    header("Location: communities.php");
    exit();
}

// Check if user is member
$member_check = mysqli_query($conn, "SELECT * FROM circle_members WHERE circle_id = '$circle_id' AND user_id = '$user_id'");
if(mysqli_num_rows($member_check) == 0){
    header("Location: communities.php");
    exit();
}

// Handle Send Message
if(isset($_POST['send'])){
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    if(!empty($message)){
        mysqli_query($conn, "INSERT INTO circle_messages (circle_id, user_id, message) VALUES ('$circle_id', '$user_id', '$message')");
    }
    header("Location: circle_chat.php?id=$circle_id");
    exit();
}

// Fetch messages
$messages_query = mysqli_query($conn, "
    SELECT m.*, u.username, u.profile_picture 
    FROM circle_messages m 
    JOIN users u ON m.user_id = u.id 
    WHERE m.circle_id = '$circle_id' 
    ORDER BY m.created_at ASC
");

include 'includes/header.php'; 
?>

<div class="app-container" style="display: flex; flex-direction: column; height: 100vh; padding: 0;">
    <!-- Chat Header -->
    <header class="flex-between" style="padding: 15px 20px; background: var(--white); border-bottom: 1px solid var(--soft-neutral); z-index: 10;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <i class="ph ph-arrow-left" style="font-size: 24px; color: var(--primary-blue); cursor: pointer;" onclick="window.location.href='communities.php'"></i>
            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--soft-blue), var(--primary-blue)); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--white);">
                <i class="ph-fill ph-circles-three" style="font-size: 20px;"></i>
            </div>
            <div>
                <h4 style="font-size: 16px; font-weight: 600;"><?php echo htmlspecialchars($circle['circle_name']); ?></h4>
                <span style="font-size: 12px; color: var(--soft-blue);">Grup Chat Lingkaran</span>
            </div>
        </div>
        <i class="ph ph-info" style="font-size: 24px; color: var(--primary-blue);"></i>
    </header>

    <!-- Messages Area -->
    <div style="flex: 1; overflow-y: auto; padding: 20px; display: flex; flex-direction: column; gap: 15px; background: #f8fafc;">
        <?php if(mysqli_num_rows($messages_query) > 0): ?>
            <?php while($msg = mysqli_fetch_assoc($messages_query)): ?>
                <?php if($msg['user_id'] == $user_id): ?>
                    <!-- Sent Message -->
                    <div style="align-self: flex-end; max-width: 80%; background: var(--primary-blue); color: var(--white); padding: 12px 16px; border-radius: 18px 18px 2px 18px; box-shadow: 0 4px 12px rgba(51, 78, 172, 0.15);">
                        <p style="font-size: 14px;"><?php echo htmlspecialchars($msg['message']); ?></p>
                        <span style="font-size: 10px; opacity: 0.8; display: block; text-align: right; margin-top: 4px;"><?php echo date('H:i', strtotime($msg['created_at'])); ?></span>
                    </div>
                <?php else: ?>
                    <!-- Received Message -->
                    <div style="align-self: flex-start; max-width: 80%; display: flex; gap: 10px;">
                        <img src="<?php echo $msg['profile_picture'] ?? 'assets/img/default-avatar.png'; ?>" style="width: 28px; height: 28px; border-radius: 50%; margin-top: auto;">
                        <div style="background: var(--white); color: var(--dark-navy); padding: 12px 16px; border-radius: 18px 18px 18px 2px; box-shadow: 0 4px 12px var(--shadow);">
                            <span style="font-size: 11px; font-weight: 700; color: var(--primary-blue); display: block; margin-bottom: 4px;"><?php echo htmlspecialchars($msg['username']); ?></span>
                            <p style="font-size: 14px;"><?php echo htmlspecialchars($msg['message']); ?></p>
                            <span style="font-size: 10px; color: var(--soft-blue); display: block; margin-top: 4px;"><?php echo date('H:i', strtotime($msg['created_at'])); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="text-align: center; margin: auto; color: var(--soft-blue); padding: 40px;">
                <i class="ph ph-chat-centered-dots" style="font-size: 48px; opacity: 0.3; margin-bottom: 10px;"></i>
                <p>Belum ada obrolan di sini. Mulai percakapan pertama!</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Input Area -->
    <div style="padding: 15px 20px; background: var(--white); border-top: 1px solid var(--soft-neutral);">
        <form action="" method="POST" style="display: flex; gap: 12px; align-items: center;">
            <div style="flex: 1; position: relative;">
                <input type="text" name="message" class="input-field" style="background: var(--soft-neutral); border: none; padding-right: 45px;" placeholder="Ketik pesan kelompok..." required autofocus autocomplete="off">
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
