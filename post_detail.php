<?php
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$current_user = $_SESSION['user'];
$current_user_id = $current_user['id'];

if(!isset($_GET['id'])){
    header("Location: home.php");
    exit();
}

$post_id = mysqli_real_escape_string($conn, $_GET['id']);

// Handle Comment Submission
if(isset($_POST['submit_comment'])){
    $comment_text = mysqli_real_escape_string($conn, $_POST['comment']);
    if(!empty($comment_text)){
        mysqli_query($conn, "INSERT INTO comments (post_id, user_id, comment) VALUES ('$post_id', '$current_user_id', '$comment_text')");
        
        // Create notification for post owner
        $post_owner_query = mysqli_query($conn, "SELECT user_id FROM posts WHERE id = '$post_id'");
        $post_owner = mysqli_fetch_assoc($post_owner_query)['user_id'];
        
        if($post_owner != $current_user_id){
            mysqli_query($conn, "INSERT INTO notifications (user_id, sender_id, type, reference_id) VALUES ('$post_owner', '$current_user_id', 'comment', '$post_id')");
        }
    }
    header("Location: post_detail.php?id=$post_id");
    exit();
}

// Fetch Post Details
$post_query = mysqli_query($conn, "
    SELECT posts.*, users.username, users.profile_picture, 
    (SELECT COUNT(*) FROM likes WHERE post_id = posts.id) as likes_count,
    (SELECT COUNT(*) FROM likes WHERE post_id = posts.id AND user_id = '$current_user_id') as is_liked
    FROM posts 
    JOIN users ON posts.user_id = users.id 
    WHERE posts.id = '$post_id'
");
$post = mysqli_fetch_assoc($post_query);

if(!$post){
    header("Location: home.php");
    exit();
}

// Fetch Comments
$comments_query = mysqli_query($conn, "
    SELECT comments.*, users.username, users.profile_picture 
    FROM comments 
    JOIN users ON comments.user_id = users.id 
    WHERE post_id = '$post_id' 
    ORDER BY created_at ASC
");

include 'includes/header.php';
?>

<div class="app-container">
    <header class="flex-between mb-20">
        <div style="display: flex; align-items: center; gap: 12px;">
            <i class="ph ph-caret-left" style="font-size: 24px; color: var(--primary-blue); cursor: pointer;" onclick="window.location.href='home.php'"></i>
            <h2 style="font-size: 24px;">Detail Postingan</h2>
        </div>
    </header>

    <!-- Main Post -->
    <div class="card post-card" style="margin-bottom: 24px; border: 2px solid var(--soft-blue);">
        <div class="post-header">
            <div class="avatar" style="background: <?php echo $post['profile_picture'] ? 'url('.$post['profile_picture'].')' : 'linear-gradient(135deg, #7096D1, #BAD6EB)'; ?>; background-size: cover;"></div>
            <div class="post-user-info">
                <h4><?php echo htmlspecialchars($post['username']); ?></h4>
                <span><?php echo date('d M Y, H:i', strtotime($post['created_at'])); ?></span>
            </div>
        </div>
        <div class="post-content">
            <p style="color: var(--dark-navy); font-size: 16px; line-height: 1.6;"><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
            <?php if($post['image']): ?>
                <img src="<?php echo $post['image']; ?>" style="width: 100%; border-radius: 16px; margin-top: 12px; box-shadow: 0 4px 12px var(--shadow);">
            <?php endif; ?>
        </div>
        <div class="post-actions" style="border-top: 1px solid var(--soft-neutral); margin-top: 16px; padding-top: 12px;">
            <div class="action-btn <?php echo $post['is_liked'] ? 'active' : ''; ?>" onclick="likePost(<?php echo $post['id']; ?>, this)">
                <i class="<?php echo $post['is_liked'] ? 'ph-fill ph-heart' : 'ph ph-heart'; ?>" style="color: <?php echo $post['is_liked'] ? '#ff4d4d' : 'inherit'; ?>;"></i> 
                <span><?php echo $post['likes_count']; ?></span>
            </div>
            <div class="action-btn">
                <i class="ph ph-chat-circle"></i> 
                <span><?php echo mysqli_num_rows($comments_query); ?></span>
            </div>
            <div class="action-btn" onclick="openReportModal(<?php echo $post['id']; ?>)">
                <i class="ph ph-warning-circle"></i>
            </div>
        </div>
    </div>

    <!-- Comments Section -->
    <div class="comments-section">
        <h3 style="font-size: 18px; margin-bottom: 16px; color: var(--dark-navy);">Komentar</h3>
        
        <?php if(mysqli_num_rows($comments_query) > 0): ?>
            <?php while($comment = mysqli_fetch_assoc($comments_query)): ?>
                <div class="comment-item" style="display: flex; gap: 12px; margin-bottom: 20px;">
                    <div class="avatar" style="width: 36px; height: 36px; background: <?php echo $comment['profile_picture'] ? 'url('.$comment['profile_picture'].')' : 'var(--pale-sky)'; ?>; background-size: cover;"></div>
                    <div style="background: var(--white); padding: 12px 16px; border-radius: 18px; flex: 1; box-shadow: 0 2px 8px var(--shadow);">
                        <p style="font-weight: 700; font-size: 13px; margin: 0; color: var(--primary-blue);"><?php echo htmlspecialchars($comment['username']); ?></p>
                        <p style="margin: 4px 0; font-size: 14px; color: var(--dark-navy);"><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></p>
                        <span style="font-size: 10px; color: var(--soft-blue);"><?php echo date('d M, H:i', strtotime($comment['created_at'])); ?></span>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align: center; color: var(--soft-blue); margin-top: 20px;">Belum ada komentar. Yuk, mulai obrolan!</p>
        <?php endif; ?>
    </div>

    <!-- Comment Input (Fixed at bottom) -->
    <div style="height: 100px;"></div> <!-- Spacer -->
    <div class="comment-input-container" style="position: fixed; bottom: 85px; left: 0; right: 0; background: var(--white); padding: 16px; border-top: 1px solid var(--soft-neutral); z-index: 100;">
        <form action="" method="POST" style="display: flex; gap: 12px; max-width: 500px; margin: 0 auto;">
            <input type="text" name="comment" class="input-field" placeholder="Tulis komentar..." required style="border-radius: 25px; background: var(--pale-sky);">
            <button type="submit" name="submit_comment" class="btn btn-primary" style="width: auto; border-radius: 50%; padding: 0; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                <i class="ph ph-paper-plane-right" style="font-size: 20px;"></i>
            </button>
        </form>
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
