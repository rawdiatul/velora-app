<?php 
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$current_user_id = $_SESSION['user']['id'];

// Fetch General Notifications (Likes, Comments, etc.)
$notifications_query = mysqli_query($conn, "
    SELECT n.*, u.username, u.profile_picture 
    FROM notifications n 
    JOIN users u ON n.sender_id = u.id 
    WHERE n.user_id = '$current_user_id' 
    ORDER BY n.created_at DESC 
    LIMIT 20
");

// Fetch Pending Friend Requests
$requests_query = mysqli_query($conn, "SELECT f.*, u.username, u.profile_picture FROM friends f JOIN users u ON f.sender_id = u.id WHERE f.receiver_id = '$current_user_id' AND f.status = 'pending' ORDER BY f.created_at DESC");

include 'includes/header.php'; 
?>

<div class="app-container">
    <header class="flex-between mb-10">
        <div style="display: flex; align-items: center; gap: 12px;">
            <i class="ph ph-caret-left" style="font-size: 24px; color: var(--primary-blue);" onclick="window.history.back()"></i>
            <h2 style="font-size: 28px;">Notifikasi</h2>
        </div>
    </header>

    <div class="mt-20">
        <!-- Friend Requests Section -->
        <?php if(mysqli_num_rows($requests_query) > 0): ?>
            <h3 class="mb-10" style="font-size: 16px; color: var(--soft-blue); font-weight: 800;">Permintaan Pertemanan</h3>
            <?php while($req = mysqli_fetch_assoc($requests_query)): ?>
                <div class="friend-request-card" style="display: flex; align-items: center; gap: 16px; padding: 16px; background: var(--white); border-radius: 20px; margin-bottom: 16px; box-shadow: 0 4px 12px var(--shadow);">
                    <img src="<?php echo $req['profile_picture'] ?? 'assets/img/default-avatar.png'; ?>" class="avatar" style="width: 48px; height: 48px; border-radius: 12px;">
                    <div style="flex: 1;">
                        <p style="color: var(--dark-navy); margin: 0; font-size: 14px;"><span style="font-weight: 700;"><?php echo htmlspecialchars($req['username']); ?></span> ingin berteman.</p>
                        <div style="display: flex; gap: 8px; margin-top: 10px;">
                            <button class="btn btn-primary" style="padding: 6px 16px; font-size: 12px; width: auto; border-radius: 10px;" onclick="friendAction(<?php echo $req['sender_id']; ?>, 'accept', this)">Terima</button>
                            <button class="btn btn-outline" style="padding: 6px 16px; font-size: 12px; width: auto; border-radius: 10px;" onclick="friendAction(<?php echo $req['sender_id']; ?>, 'reject', this)">Tolak</button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>

        <!-- General Notifications Section -->
        <h3 class="mb-10 mt-20" style="font-size: 16px; color: var(--soft-blue); font-weight: 800;">Aktivitas Terbaru</h3>
        <?php if(mysqli_num_rows($notifications_query) > 0): ?>
            <?php while($notif = mysqli_fetch_assoc($notifications_query)): ?>
                <div class="notification-item" onclick="window.location.href='post_detail.php?id=<?php echo $notif['reference_id']; ?>'" style="display: flex; align-items: center; gap: 16px; padding: 16px; background: <?php echo $notif['is_read'] ? 'transparent' : 'rgba(112, 150, 209, 0.05)'; ?>; border-bottom: 1px solid var(--soft-neutral); cursor: pointer;">
                    <img src="<?php echo $notif['profile_picture'] ?? 'assets/img/default-avatar.png'; ?>" style="width: 44px; height: 44px; border-radius: 12px; object-fit: cover;">
                    <div style="flex: 1;">
                        <p style="font-size: 14px; color: var(--dark-navy); margin: 0;">
                            <span style="font-weight: 700;"><?php echo htmlspecialchars($notif['username']); ?></span>
                            <?php 
                                if($notif['type'] == 'like') echo " menyukai postinganmu.";
                                elseif($notif['type'] == 'comment') echo " mengomentari postinganmu.";
                                elseif($notif['type'] == 'circle_invite') echo " mengundangmu ke lingkaran.";
                            ?>
                        </p>
                        <span style="font-size: 11px; color: var(--soft-blue);"><?php echo date('d M, H:i', strtotime($notif['created_at'])); ?></span>
                    </div>
                    <div style="color: var(--primary-blue);">
                        <?php if($notif['type'] == 'like'): ?>
                            <i class="ph-fill ph-heart" style="color: #ff4d4d;"></i>
                        <?php elseif($notif['type'] == 'comment'): ?>
                            <i class="ph-fill ph-chat-circle"></i>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 40px 20px; opacity: 0.6;">
                <i class="ph ph-bell-slash" style="font-size: 48px; color: var(--soft-blue); margin-bottom: 12px;"></i>
                <p style="color: var(--dark-navy);">Belum ada notifikasi baru.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/navbar.php'; ?>
<script>
function friendAction(targetId, action, btn) {
    const formData = new FormData();
    formData.append('target_id', targetId);
    formData.append('action', action);

    fetch('search_users.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        if (data.includes('success')) {
            const card = btn.closest('.friend-request-card');
            card.style.opacity = '0';
            setTimeout(() => card.remove(), 300);
        }
    });
}
</script>
<script src="assets/js/main.js"></script>
</body>
</html>
