<?php
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$error = "";

if(isset($_POST['create'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);

    $query = mysqli_query($conn, "INSERT INTO circles (circle_name, description, category, created_by) VALUES ('$name', '$description', '$category', '$user_id')");
    
    if($query){
        $new_id = mysqli_insert_id($conn);
        // Automatically join the creator
        mysqli_query($conn, "INSERT INTO circle_members (circle_id, user_id) VALUES ('$new_id', '$user_id')");
        header("Location: circle_messages.php?id=$new_id");
        exit();
    } else {
        $error = "Gagal membuat lingkaran.";
    }
}

include 'includes/header.php';
?>

<div class="app-container">
    <header class="flex-between mb-10">
        <div style="display: flex; align-items: center; gap: 12px;">
            <i class="ph ph-caret-left" style="font-size: 24px; color: var(--primary-blue);" onclick="window.history.back()"></i>
            <h2 style="font-size: 28px;">Buat Lingkaran</h2>
        </div>
    </header>

    <div class="card mt-20">
        <?php if($error): ?>
            <p style="color: #ff4d4d; text-align: center; margin-bottom: 15px;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Nama Lingkaran</label>
                <input type="text" name="name" class="input-field" placeholder="Contoh: Pencinta Kopi Kampus" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" class="input-field" style="height: 100px; resize: none;" placeholder="Ceritakan tentang komunitasmu..." required></textarea>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="category" class="input-field" required>
                    <option value="Hobi">Hobi</option>
                    <option value="Akademik">Akademik</option>
                    <option value="Musik">Musik</option>
                    <option value="Olahraga">Olahraga</option>
                    <option value="Seni">Seni</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <button type="submit" name="create" class="btn btn-primary mt-20">Buat Sekarang</button>
        </form>
    </div>
</div>

<?php include 'includes/navbar.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
