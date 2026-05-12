<?php 
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$current_user_id = $_SESSION['user']['id'];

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
            <h3 class="mb-10" style="font-size: 16px; color: var(--soft-blue);">Permintaan Pertemanan</h3>
            <?php while($req = mysqli_fetch_assoc($requests_query)): ?>
                <div class="friend-request-card" style="display: flex; align-items: center; gap: 16px; padding: 16px; background: var(--white); border-radius: 20px; margin-bottom: 16px; box-shadow: 0 4px 12px var(--shadow);">
                    <img src="<?php echo $req['profile_picture'] ?? 'assets/img/default-avatar.png'; ?>" class="avatar" style="width: 48px; height: 48px;">
                    <div style="flex: 1;">
                        <p style="color: var(--dark-navy); margin: 0;"><span style="font-weight: 700;"><?php echo htmlspecialchars($req['username']); ?></span> ingin berteman denganmu.</p>
                        <div style="display: flex; gap: 8px; margin-top: 10px;">
                            <button class="btn btn-primary" style="padding: 6px 16px; font-size: 12px; width: auto; border-radius: 10px;" onclick="friendAction(<?php echo $req['sender_id']; ?>, 'accept', this)">Terima</button>
                            <button class="btn btn-outline" style="padding: 6px 16px; font-size: 12px; width: auto; border-radius: 10px;" onclick="friendAction(<?php echo $req['sender_id']; ?>, 'reject', this)">Tolak</button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>

        <!-- Static Placeholder for other notifications -->
        <div style="display: flex; align-items: flex-start; gap: 16px; padding: 16px; border-bottom: 1px solid var(--soft-neutral); margin-bottom: 16px; opacity: 0.6;">
            <div style="width: 48px; height: 48px; background: var(--pale-sky); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary-blue);">
                <i class="ph ph-info" style="font-size: 24px;"></i>
            </div>
            <div>
                <p style="color: var(--dark-navy);">Belum ada notifikasi aktivitas lainnya.</p>
                <span style="font-size: 12px; color: var(--soft-blue);">Pantau terus keseruan di Velora!</span>
            </div>
        </div>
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
