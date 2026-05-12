<?php 
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

if(isset($_POST['post'])){
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $user_id = $user['id'];
    $image_path = "";

    // Handle Image Upload
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $target_dir = "uploads/posts/";
        $file_ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $file_name = time() . "_" . $user_id . "." . $file_ext;
        $target_file = $target_dir . $file_name;

        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
            $image_path = $target_file;
        }
    }
    
    if(!empty($content) || !empty($image_path)){
        mysqli_query($conn, "INSERT INTO posts (user_id, content, image) VALUES ('$user_id', '$content', '$image_path')");
        header("Location: home.php");
        exit();
    }
}

include 'includes/header.php'; 
?>

<div class="app-container">
    <header class="flex-between mb-10" style="padding: 10px 0;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <i class="ph ph-arrow-left" style="font-size: 24px; color: var(--primary-blue); cursor: pointer;" onclick="window.location.href='home.php'"></i>
            <h2 style="font-size: 24px;">Buat Postingan</h2>
        </div>
    </header>

    <div class="card mt-20" style="padding: 20px;">
        <div class="post-header" style="margin-bottom: 20px;">
            <div class="avatar" style="background: <?php echo $user['profile_picture'] ? 'url('.$user['profile_picture'].')' : 'linear-gradient(135deg, #7096D1, #BAD6EB)'; ?>; background-size: cover;"></div>
            <div class="post-user-info">
                <h4><?php echo htmlspecialchars($user['username']); ?></h4>
                <span>Berbagi pikiranmu hari ini...</span>
            </div>
        </div>

        <form action="" method="POST" enctype="multipart/form-data">
            <textarea name="content" class="input-field" style="height: 150px; resize: none; border: none; padding: 0; font-size: 18px; background: transparent;" placeholder="Apa yang ada di pikiranmu?" required autofocus></textarea>
            
            <div id="image-preview-container" style="margin-top: 15px; display: none;">
                <img id="image-preview" src="#" style="width: 100%; border-radius: 12px; max-height: 300px; object-fit: cover;">
            </div>

            <div style="margin-top: 20px; border-top: 1px solid var(--pale-sky); padding-top: 20px;">
                <p style="font-weight: 600; color: var(--soft-blue); margin-bottom: 12px;">Tambahkan ke postingan</p>
                <div style="display: flex; gap: 15px;">
                    <label for="image-upload" style="width: 45px; height: 45px; background: #eef2ff; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--primary-blue); cursor: pointer;">
                        <i class="ph ph-image" style="font-size: 24px;"></i>
                        <input type="file" id="image-upload" name="image" style="display: none;" accept="image/*" onchange="previewImage(this)">
                    </label>
                    <div style="width: 45px; height: 45px; background: #fff7ed; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #f97316; cursor: pointer;">
                        <i class="ph ph-hash" style="font-size: 24px;"></i>
                    </div>
                </div>
            </div>

            <button type="submit" name="post" class="btn btn-primary mt-20" style="width: 100%; height: 50px; font-size: 16px;">Posting Sekarang ✦</button>
        </form>
    </div>
</div>

<?php include 'includes/navbar.php'; ?>
<script src="assets/js/main.js"></script>
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('image-preview').src = e.target.result;
                document.getElementById('image-preview-container').style.display = 'block';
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
