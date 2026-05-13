<?php 
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$user_id = $user['id'];

// Fetch recent chats (users who have messaged the current user or vice versa)
$chats_query = mysqli_query($conn, "
    SELECT DISTINCT u.id, u.username, u.profile_picture 
    FROM users u 
    JOIN chats c ON (u.id = c.sender_id OR u.id = c.receiver_id) 
    WHERE (c.sender_id = '$user_id' OR c.receiver_id = '$user_id') 
    AND u.id != '$user_id'
");

include 'includes/header.php'; 
?>

<div class="app-container">
    <header class="flex-between mb-10">
        <h2 style="font-size: 28px;">Pesan</h2>
        <i class="ph ph-note-pencil" style="font-size: 24px; color: var(--primary-blue);"></i>
    </header>

    <!-- Search Bar -->
    <div class="mt-20">
        <div style="position: relative;">
            <i class="ph ph-magnifying-glass" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--soft-blue);"></i>
            <input type="text" class="input-field" style="padding-left: 48px; background: var(--soft-neutral); border: none;" placeholder="Cari percakapan...">
        </div>
    </div>

    <!-- Active Circles / Groups -->
    <div class="mt-20">
        <div style="display: flex; gap: 16px; overflow-x: auto; padding-bottom: 10px; scrollbar-width: none;">
            <div style="display: flex; flex-direction: column; align-items: center; min-width: 64px; cursor: pointer;" onclick="window.location.href='discover.php'">
                <div style="width: 56px; height: 56px; border-radius: 50%; background: var(--primary-blue); display: flex; align-items: center; justify-content: center; color: var(--white); margin-bottom: 4px; border: 3px solid var(--white); box-shadow: 0 0 0 2px var(--primary-blue);">
                    <i class="ph ph-plus" style="font-size: 24px;"></i>
                </div>
                <span style="font-size: 11px; font-weight: 500;">Cari</span>
            </div>
            <?php 
            // Reuse the same query for top circles/active users for now
            mysqli_data_seek($chats_query, 0);
            while($chat_user = mysqli_fetch_assoc($chats_query)): 
            ?>
            <div style="display: flex; flex-direction: column; align-items: center; min-width: 64px; cursor: pointer;" onclick="window.location.href='message_detail.php?user_id=<?php echo $chat_user['id']; ?>'">
                <div class="avatar" style="width: 56px; height: 56px; border: 2px solid var(--white); box-shadow: 0 4px 12px var(--shadow); background: <?php echo $chat_user['profile_picture'] ? 'url('.$chat_user['profile_picture'].')' : '#BAD6EB'; ?>; background-size: cover;"></div>
                <span style="font-size: 11px; font-weight: 500;"><?php echo htmlspecialchars($chat_user['username']); ?></span>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Chat List -->
    <div class="mt-20">
        <?php 
        mysqli_data_seek($chats_query, 0);
        if(mysqli_num_rows($chats_query) > 0): 
            while($chat_user = mysqli_fetch_assoc($chats_query)): 
                // Fetch last message
                $last_msg_query = mysqli_query($conn, "SELECT * FROM chats WHERE (sender_id = '$user_id' AND receiver_id = '{$chat_user['id']}') OR (sender_id = '{$chat_user['id']}' AND receiver_id = '$user_id') ORDER BY created_at DESC LIMIT 1");
                $last_msg = mysqli_fetch_assoc($last_msg_query);
        ?>
        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px; cursor: pointer;" onclick="window.location.href='message_detail.php?user_id=<?php echo $chat_user['id']; ?>'">
            <div class="avatar" style="width: 64px; height: 64px; background: <?php echo $chat_user['profile_picture'] ? 'url('.$chat_user['profile_picture'].')' : '#BAD6EB'; ?>; background-size: cover;"></div>
            <div style="flex: 1; border-bottom: 1px solid var(--soft-neutral); padding-bottom: 12px;">
                <div class="flex-between">
                    <h4 style="font-weight: 600;"><?php echo htmlspecialchars($chat_user['username']); ?></h4>
                    <span style="font-size: 12px; color: var(--soft-blue);"><?php echo $last_msg ? date('H:i', strtotime($last_msg['created_at'])) : ''; ?></span>
                </div>
                <p style="font-size: 13px; color: var(--gray-dark); margin-top: 2px;"><?php echo $last_msg ? htmlspecialchars(substr($last_msg['message'], 0, 30)) . '...' : 'Mulai percakapan ✨'; ?></p>
            </div>
        </div>
        <?php endwhile; ?>
        <?php else: ?>
            <div class="text-center" style="margin-top: 40px;">
                <p style="color: var(--soft-blue);">Belum ada pesan. Cari teman di Jelajah!</p>
                <button class="btn btn-primary mt-20" onclick="window.location.href='discover.php'">Jelajah Sekarang</button>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/navbar.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>

<?php include 'includes/navbar.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
