<?php 
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// Handle Post Creation
if(isset($_POST['post'])){
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $user_id = $user['id'];
    $image_path = "";

    if(isset($_FILES['post_image']) && $_FILES['post_image']['error'] == 0){
        $target_dir = "uploads/posts/";
        if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $file_ext = pathinfo($_FILES["post_image"]["name"], PATHINFO_EXTENSION);
        $file_name = "post_" . $user_id . "_" . time() . "." . $file_ext;
        $target_file = $target_dir . $file_name;

        if(move_uploaded_file($_FILES["post_image"]["tmp_name"], $target_file)){
            $image_path = $target_file;
        }
    }
    
    if(!empty($content) || !empty($image_path)){
        mysqli_query($conn, "INSERT INTO posts (user_id, content, image) VALUES ('$user_id', '$content', '$image_path')");
    }
    header("Location: home.php");
    exit();
}

// Fetch Posts with Like and Comment counts
$current_user_id = $user['id'];
$posts_query = mysqli_query($conn, "
    SELECT posts.*, users.username, users.profile_picture, 
    (SELECT COUNT(*) FROM likes WHERE post_id = posts.id) as likes_count,
    (SELECT COUNT(*) FROM comments WHERE post_id = posts.id) as comments_count,
    (SELECT COUNT(*) FROM likes WHERE post_id = posts.id AND user_id = '$current_user_id') as is_liked
    FROM posts 
    JOIN users ON posts.user_id = users.id 
    ORDER BY posts.created_at DESC
");

include 'includes/header.php'; 
?>

<div class="app-container">
    <!-- Top Header -->
    <?php
    $current_user_id = $user['id'];
    $notif_count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM friends WHERE receiver_id = '$current_user_id' AND status = 'pending'");
    $notif_count = mysqli_fetch_assoc($notif_count_query)['total'];
    ?>
    <header class="flex-between mb-10" style="padding: 10px 0;">
        <h2 style="font-size: 28px;">Beranda</h2>
        <div style="display: flex; gap: 12px;">
            <div style="position: relative;" onclick="window.location.href='notifications.php'">
                <i class="ph ph-bell" style="font-size: 24px; color: var(--primary-blue);"></i>
                <?php if($notif_count > 0): ?>
                    <div style="position: absolute; top: -2px; right: -2px; width: 12px; height: 12px; background: #ff4d4d; border-radius: 50%; border: 2px solid var(--white);"></div>
                <?php endif; ?>
            </div>
            <i class="ph ph-magnifying-glass" style="font-size: 24px; color: var(--primary-blue);" onclick="window.location.href='discover.php'"></i>
            <i class="ph ph-gear" style="font-size: 24px; color: var(--primary-blue); cursor: pointer;" onclick="window.location.href='settings.php'"></i>
        </div>
    </header>

    <!-- Trending Section -->
    <div class="mt-20">
        <h3 class="mb-10">Lingkaran Populer</h3>
        <div style="display: flex; gap: 12px; overflow-x: auto; padding-bottom: 10px; scrollbar-width: none;">
            <div class="glass-card" style="min-width: 140px; padding: 12px; text-align: center;">
                <i class="ph-fill ph-book-open" style="font-size: 24px; color: var(--soft-blue);"></i>
                <p style="margin-top: 8px; font-weight: 600; color: var(--dark-navy);">Study Buddy</p>
            </div>
            <div class="glass-card" style="min-width: 140px; padding: 12px; text-align: center;">
                <i class="ph-fill ph-music-notes" style="font-size: 24px; color: var(--soft-blue);"></i>
                <p style="margin-top: 8px; font-weight: 600; color: var(--dark-navy);">Indie Vibes</p>
            </div>
            <div class="glass-card" style="min-width: 140px; padding: 12px; text-align: center;">
                <i class="ph-fill ph-camera" style="font-size: 24px; color: var(--soft-blue);"></i>
                <p style="margin-top: 8px; font-weight: 600; color: var(--dark-navy);">Fotografi</p>
            </div>
        </div>
    </div>

    <!-- Feed -->
    <div class="mt-20">
        <?php if(mysqli_num_rows($posts_query) > 0): ?>
            <?php while($post = mysqli_fetch_assoc($posts_query)): ?>
                <div class="card post-card">
                    <div class="post-header">
                        <div class="avatar" style="background: <?php echo $post['profile_picture'] ? 'url('.$post['profile_picture'].')' : 'linear-gradient(135deg, #7096D1, #BAD6EB)'; ?>; background-size: cover;"></div>
                        <div class="post-user-info">
                            <h4><?php echo htmlspecialchars($post['username']); ?></h4>
                            <span><?php echo date('d M Y', strtotime($post['created_at'])); ?></span>
                        </div>
                        <i class="ph ph-dots-three-vertical" style="margin-left: auto;"></i>
                    </div>
                    <div class="post-content">
                        <p style="color: var(--dark-navy);"><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
                        <?php if($post['image']): ?>
                            <img src="<?php echo $post['image']; ?>" style="width: 100%; border-radius: 12px; margin-top: 10px;">
                        <?php endif; ?>
                    </div>
                    <div class="post-actions">
                        <div class="action-btn <?php echo $post['is_liked'] ? 'active' : ''; ?>" onclick="likePost(<?php echo $post['id']; ?>, this)">
                            <i class="<?php echo $post['is_liked'] ? 'ph-fill ph-heart' : 'ph ph-heart'; ?>" style="color: <?php echo $post['is_liked'] ? '#ff4d4d' : 'inherit'; ?>;"></i> 
                            <span><?php echo $post['likes_count']; ?></span>
                        </div>
                        <div class="action-btn" onclick="window.location.href='post_detail.php?id=<?php echo $post['id']; ?>'">
                            <i class="ph ph-chat-circle"></i> 
                            <span><?php echo $post['comments_count']; ?></span>
                        </div>
                        <div class="action-btn" onclick="openReportModal(<?php echo $post['id']; ?>)">
                            <i class="ph ph-warning-circle"></i>
                        </div>
                        <div class="action-btn"><i class="ph ph-share-network"></i></div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center" style="margin-top: 20px; color: var(--soft-blue);">Belum ada postingan. Jadilah yang pertama!</p>
        <?php endif; ?>
    </div>

    <!-- Floating Action Button -->
    <div style="position: fixed; bottom: 110px; right: 24px; width: 56px; height: 56px; background: var(--primary-blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--white); box-shadow: 0 8px 24px rgba(51, 78, 172, 0.4); z-index: 100;" onclick="window.location.href='create_post.php'">
        <i class="ph ph-plus" style="font-size: 28px;"></i>
    </div>
</div>

<!-- Create Post Modal -->
<div class="modal-overlay" id="create-post-modal">
    <div class="modal-content">
        <div class="flex-between mb-10">
            <h3>Buat Postingan</h3>
            <i class="ph ph-x" style="font-size: 24px;" onclick="Velora.closeModal('create-post-modal')"></i>
        </div>
        <form action="" method="POST" enctype="multipart/form-data">
            <textarea name="content" class="input-field" style="height: 120px; resize: none; margin-top: 16px;" placeholder="Apa yang ada di pikiranmu?" required></textarea>
            <div style="margin-top: 16px;">
                <label style="font-size: 13px; font-weight: 700; display: block; margin-bottom: 8px;">Tambah Foto</label>
                <input type="file" name="post_image" class="input-field" accept="image/*">
            </div>
            <button type="submit" name="post" class="btn btn-primary mt-20">Posting</button>
        </form>
    </div>
</div>

<!-- Report Modal -->
<div class="modal-overlay" id="report-modal">
    <div class="modal-content">
        <div class="flex-between mb-10">
            <h3>Laporkan Postingan</h3>
            <i class="ph ph-x" style="font-size: 24px; cursor: pointer;" onclick="Velora.closeModal('report-modal')"></i>
        </div>
        <p style="font-size: 13px; color: var(--gray-dark); margin-bottom: 20px;">Mengapa Anda melaporkan postingan ini?</p>
        <form action="report_post.php" method="POST">
            <input type="hidden" name="post_id" id="report_post_id">
            <div class="form-group">
                <select name="reason" class="input-field" required>
                    <option value="">Pilih Alasan...</option>
                    <option value="Spam">Spam</option>
                    <option value="Pelecehan">Pelecehan atau Bullying</option>
                    <option value="Konten Tidak Pantas">Konten Tidak Pantas</option>
                    <option value="Ujaran Kebencian">Ujaran Kebencian</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary mt-20" style="background: #ff4d4d; border-color: #d63031;">Kirim Laporan</button>
        </form>
    </div>
</div>

<script>
function likePost(postId, btn) {
    const icon = btn.querySelector('i');
    const countSpan = btn.querySelector('span');
    
    fetch('like_post.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'post_id=' + postId
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'liked') {
            icon.classList.remove('ph');
            icon.classList.add('ph-fill');
            icon.style.color = '#ff4d4d';
            countSpan.innerText = parseInt(countSpan.innerText) + 1;
        } else if(data.status === 'unliked') {
            icon.classList.remove('ph-fill');
            icon.classList.add('ph');
            icon.style.color = 'inherit';
            countSpan.innerText = parseInt(countSpan.innerText) - 1;
        }
    });
}

function openReportModal(postId) {
    document.getElementById('report_post_id').value = postId;
    Velora.openModal('report-modal');
}
</script>

<?php include 'includes/navbar.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
