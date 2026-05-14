<?php 
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$user_id = $user['id'];

// Handle Profile Update
if(isset($_POST['update_profile'])){
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);
    $hobbies = mysqli_real_escape_string($conn, $_POST['hobbies']);
    $music_taste = mysqli_real_escape_string($conn, $_POST['music_taste']);
    $spotify_link = mysqli_real_escape_string($conn, $_POST['spotify_link']);
    $profile_picture = $user['profile_picture'];
    
    // Convert Spotify open link to embed link if needed
    if(strpos($spotify_link, 'open.spotify.com/track/') !== false) {
        $spotify_link = str_replace('open.spotify.com/track/', 'open.spotify.com/embed/track/', $spotify_link);
    } elseif(strpos($spotify_link, 'open.spotify.com/album/') !== false) {
        $spotify_link = str_replace('open.spotify.com/album/', 'open.spotify.com/embed/album/', $spotify_link);
    } elseif(strpos($spotify_link, 'open.spotify.com/playlist/') !== false) {
        $spotify_link = str_replace('open.spotify.com/playlist/', 'open.spotify.com/embed/playlist/', $spotify_link);
    }

    // Handle Profile Picture Upload
    if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0){
        $target_dir = "uploads/profiles/";
        if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $file_ext = pathinfo($_FILES["profile_pic"]["name"], PATHINFO_EXTENSION);
        $file_name = "profile_" . $user_id . "_" . time() . "." . $file_ext;
        $target_file = $target_dir . $file_name;

        if(move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)){
            $profile_picture = $target_file;
        }
    }
    
    $update_query = mysqli_query($conn, "UPDATE users SET bio='$bio', hobbies='$hobbies', music_taste='$music_taste', spotify_link='$spotify_link', profile_picture='$profile_picture' WHERE id='$user_id'");
    if($update_query){
        $refreshed_user_query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
        $_SESSION['user'] = mysqli_fetch_assoc($refreshed_user_query);
        header("Location: profile.php");
        exit();
    }
}

// Fetch stats
$post_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM posts WHERE user_id = '$user_id'"))['total'];
$friend_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM friends WHERE (sender_id = '$user_id' OR receiver_id = '$user_id') AND status = 'accepted'"))['total'];
$circle_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM circle_members WHERE user_id = '$user_id'"))['total'];

// Fetch posts for feed and grid
$posts_query = mysqli_query($conn, "SELECT * FROM posts WHERE user_id = '$user_id' ORDER BY created_at DESC");

include 'includes/header.php'; 
?>

<div class="app-container" style="padding: 0;">
    <!-- Profile Header (X Style) -->
    <div style="position: relative;">
        <!-- Banner -->
        <div style="width: 100%; height: 160px; background: linear-gradient(135deg, var(--bubblegum), var(--dreamy-lavender)); border-bottom: var(--border-soft);">
            <div style="position: absolute; top: 15px; left: 15px; display: flex; gap: 10px;">
                 <i class="ph ph-arrow-left" style="font-size: 24px; color: var(--white); cursor: pointer; text-shadow: 2px 2px var(--cyber-black);" onclick="window.history.back()"></i>
            </div>
            <div style="position: absolute; top: 15px; right: 15px; display: flex; gap: 15px; align-items: center;">
                 <?php if($user['role'] === 'admin'): ?>
                    <i class="ph ph-shield-check" style="font-size: 24px; color: var(--neon-cyan); cursor: pointer; text-shadow: 2px 2px var(--cyber-black);" onclick="window.location.href='admin/dashboard.php'" title="Admin Panel"></i>
                 <?php endif; ?>
                 <i class="ph ph-gear" style="font-size: 24px; color: var(--white); cursor: pointer; text-shadow: 2px 2px var(--cyber-black);" onclick="window.location.href='settings.php'"></i>
                 <i class="ph ph-sign-out" style="font-size: 24px; color: #ff4d4d; cursor: pointer; text-shadow: 2px 2px var(--cyber-black);" onclick="window.location.href='logout.php'"></i>
            </div>
        </div>

        <!-- Avatar & Actions -->
        <div style="padding: 0 20px; position: relative; margin-top: -50px; display: flex; justify-content: space-between; align-items: flex-end;">
            <div class="avatar" style="width: 100px; height: 100px; border: var(--border-soft); box-shadow: var(--glow-pink); background: <?php echo $user['profile_picture'] ? 'url('.$user['profile_picture'].')' : 'var(--white)'; ?>; background-size: cover; background-position: center; border-radius: 20px;"></div>
            <button class="btn btn-primary" style="width: auto; padding: 10px 20px; font-size: 14px; border-radius: 12px;" onclick="Velora.openModal('edit-profile-modal')">Edit Profil</button>
        </div>
    </div>

    <!-- Profile Info -->
    <div style="padding: 15px 20px;">
        <h2 style="font-size: 22px; margin: 0;"><?php echo htmlspecialchars($user['username']); ?></h2>
        <p style="font-size: 13px; color: var(--y2k-purple); font-weight: 600;"><?php echo htmlspecialchars($user['email']); ?></p>
        <p style="margin-top: 10px; font-size: 14px; color: var(--text-main); line-height: 1.4;"><?php echo nl2br(htmlspecialchars($user['bio'] ?? '✨ No bio yet. Add one to show your vibe! ✨')); ?></p>
        
        <!-- Stats Row (IG Style) -->
        <div style="display: flex; gap: 24px; margin-top: 20px; padding: 15px 0; border-top: 1px solid rgba(0,0,0,0.1); border-bottom: 1px solid rgba(0,0,0,0.1);">
            <div style="text-align: center;">
                <span style="display: block; font-weight: 800; font-size: 16px;"><?php echo $post_count; ?></span>
                <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">Posts</span>
            </div>
            <div style="text-align: center;">
                <span style="display: block; font-weight: 800; font-size: 16px;"><?php echo $friend_count; ?></span>
                <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">Friends</span>
            </div>
            <div style="text-align: center;">
                <span style="display: block; font-weight: 800; font-size: 16px;"><?php echo $circle_count; ?></span>
                <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">Circles</span>
            </div>
        </div>
    </div>

    <!-- Content Tabs (IG/TikTok Style) -->
    <div style="margin-top: 5px;">
        <div style="display: flex; border-bottom: 1px solid rgba(0,0,0,0.1);">
            <div class="tab-item active" onclick="switchTab('grid')" id="tab-grid" style="flex: 1; text-align: center; padding: 15px; cursor: pointer; color: var(--bubblegum);"><i class="ph ph-squares-four" style="font-size: 24px;"></i></div>
            <div class="tab-item" onclick="switchTab('feed')" id="tab-feed" style="flex: 1; text-align: center; padding: 15px; cursor: pointer; color: var(--y2k-purple);"><i class="ph ph-list" style="font-size: 24px;"></i></div>
            <div class="tab-item" onclick="switchTab('music')" id="tab-music" style="flex: 1; text-align: center; padding: 15px; cursor: pointer; color: var(--y2k-purple);"><i class="ph ph-music-notes" style="font-size: 24px;"></i></div>
        </div>

        <div id="content-grid" class="tab-content" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2px; padding: 2px;">
            <?php 
            mysqli_data_seek($posts_query, 0);
            while($p = mysqli_fetch_assoc($posts_query)): 
            ?>
                <div style="aspect-ratio: 1/1; background: var(--white); border: 1px solid var(--soft-lavender); overflow: hidden;">
                    <img src="<?php echo $p['image'] ?? 'https://via.placeholder.com/300?text=Velora+Post'; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            <?php endwhile; ?>
        </div>

        <div id="content-feed" class="tab-content" style="display: none; padding: 20px;">
             <?php 
             mysqli_data_seek($posts_query, 0);
             while($p = mysqli_fetch_assoc($posts_query)): 
             ?>
                <div class="card" style="margin-bottom: 15px;">
                    <p style="font-size: 14px; margin: 0;"><?php echo nl2br(htmlspecialchars($p['content'])); ?></p>
                    <span style="font-size: 11px; color: var(--electric-purple); display: block; margin-top: 8px;"><?php echo date('d M Y', strtotime($p['created_at'])); ?></span>
                </div>
             <?php endwhile; ?>
        </div>

        <div id="content-music" class="tab-content" style="display: none; padding: 20px;">
             <div class="card" style="background: var(--y2k-purple); color: var(--white); border: none; box-shadow: 8px 8px 0 var(--sky-blue);">
                 <div class="sticker">Vibe Check</div>
                 <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                     <i class="ph-fill ph-spotify-logo" style="font-size: 32px; color: #1DB954;"></i>
                     <h3 style="margin: 0; color: var(--white);">My Anthem</h3>
                 </div>
                 
                 <?php if(!empty($user['spotify_link'])): ?>
                    <div style="border-radius: 12px; overflow: hidden; margin-top: 10px;">
                        <iframe src="<?php echo $user['spotify_link']; ?>" width="100%" height="80" frameborder="0" allowtransparency="true" allow="encrypted-media"></iframe>
                    </div>
                    <p style="font-size: 11px; margin-top: 10px; color: var(--sky-blue); text-align: center;">Klik untuk buka di Spotify</p>
                 <?php else: ?>
                    <p style="font-size: 14px; line-height: 1.6; color: var(--sky-blue); font-weight: 600; cursor: pointer;" onclick="window.open('https://open.spotify.com/search/<?php echo urlencode($user['music_taste']); ?>', '_blank')">
                        <?php echo htmlspecialchars($user['music_taste'] ?? 'No music taste set yet!'); ?>
                        <i class="ph ph-arrow-square-out" style="font-size: 14px; vertical-align: middle;"></i>
                    </p>
                 <?php endif; ?>
             </div>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal-overlay" id="edit-profile-modal">
    <div class="modal-content">
        <div class="flex-between mb-10">
            <h3>Update Profile</h3>
            <i class="ph ph-x" style="font-size: 24px;" onclick="Velora.closeModal('edit-profile-modal')"></i>
        </div>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="text-center mb-20">
                 <div id="profile-preview" class="avatar" style="width: 80px; height: 80px; margin: 0 auto; background: <?php echo $user['profile_picture'] ? 'url('.$user['profile_picture'].')' : 'var(--sky-blue)'; ?>; background-size: cover; background-position: center; border: var(--border-soft);"></div>
                 <label for="profile-pic-upload" style="color: var(--bubblegum); font-weight: 800; margin-top: 8px; cursor: pointer; display: block; text-transform: uppercase; font-size: 12px;">Change Avatar</label>
                 <input type="file" id="profile-pic-upload" name="profile_pic" style="display: none;" accept="image/*" onchange="previewProfilePic(this)">
            </div>
            <div class="form-group">
                <label>Bio</label>
                <textarea name="bio" class="input-field" style="height: 80px; resize: none;"><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label>Hobbies (comma separated)</label>
                <input type="text" name="hobbies" class="input-field" value="<?php echo htmlspecialchars($user['hobbies'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Favorite Music (e.g. Artist - Song)</label>
                <input type="text" name="music_taste" class="input-field" value="<?php echo htmlspecialchars($user['music_taste'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Spotify Link (Track/Album Link)</label>
                <input type="text" name="spotify_link" class="input-field" placeholder="https://open.spotify.com/track/..." value="<?php echo htmlspecialchars($user['spotify_link'] ?? ''); ?>">
            </div>
            <button type="submit" name="update_profile" class="btn btn-primary mt-20">Save My Vibe</button>
        </form>
    </div>
</div>

<style>
    .tab-item { transition: all 0.3s ease; }
    .tab-item.active { border-bottom: 2px solid var(--primary-pink); }
    .tab-content { animation: fadeIn 0.4s ease; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
</style>

<?php include 'includes/navbar.php'; ?>
<script src="assets/js/main.js"></script>
<script>
    function switchTab(tab) {
        document.querySelectorAll('.tab-content').forEach(c => c.style.display = 'none');
        document.querySelectorAll('.tab-item').forEach(i => {
            i.style.color = 'var(--y2k-purple)';
            i.classList.remove('active');
        });
        
        document.getElementById('content-' + tab).style.display = tab === 'grid' ? 'grid' : 'block';
        document.getElementById('tab-' + tab).style.color = 'var(--bubblegum)';
        document.getElementById('tab-' + tab).classList.add('active');
    }

    function previewProfilePic(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profile-preview').style.backgroundImage = 'url(' + e.target.result + ')';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
</body>
</html>

<?php include 'includes/navbar.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
