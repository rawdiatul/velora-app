<?php
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$user_id = $user['id'];

$success_msg = "";
$error_msg = "";

// Handle Settings Update
if(isset($_POST['update_account'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $new_password = $_POST['new_password'];
    $is_private = isset($_POST['is_private']) ? 1 : 0;
    $show_activity = isset($_POST['show_activity']) ? 1 : 0;
    
    // Check if username/email already exists (excluding current user)
    $check_query = mysqli_query($conn, "SELECT id FROM users WHERE (username='$username' OR email='$email') AND id != '$user_id'");
    if(mysqli_num_rows($check_query) > 0){
        $error_msg = "Username atau Email sudah digunakan!";
    } else {
        $update_sql = "UPDATE users SET username='$username', email='$email', is_private='$is_private', show_activity='$show_activity'";
        if(!empty($new_password)){
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_sql .= ", password='$hashed_password'";
        }
        $update_sql .= " WHERE id='$user_id'";
        
        if(mysqli_query($conn, $update_sql)){
            $success_msg = "Pengaturan berhasil diperbarui!";
            // Update session
            $refreshed_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));
            $_SESSION['user'] = $refreshed_user;
            $user = $_SESSION['user'];
        } else {
            $error_msg = "Gagal memperbarui pengaturan.";
        }
    }
}

include 'includes/header.php';
?>

<div class="app-container">
    <header class="flex-between mb-20" style="padding: 10px 0;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <i class="ph ph-arrow-left" style="font-size: 24px; cursor: pointer; color: var(--y2k-purple);" onclick="window.history.back()"></i>
            <h2 style="font-size: 24px; margin: 0;">Pengaturan</h2>
        </div>
    </header>

    <?php if($success_msg): ?>
        <div class="card" style="background: var(--soft-mint); border-color: var(--y2k-purple); margin-bottom: 20px; padding: 12px;">
            <p style="color: var(--y2k-purple); font-weight: 700; font-size: 13px; margin: 0;">✨ <?php echo $success_msg; ?></p>
        </div>
    <?php endif; ?>

    <?php if($error_msg): ?>
        <div class="card" style="background: #ffc1c1; border-color: #ff4d4d; margin-bottom: 20px; padding: 12px;">
            <p style="color: #ff4d4d; font-weight: 700; font-size: 13px; margin: 0;">❌ <?php echo $error_msg; ?></p>
        </div>
    <?php endif; ?>

    <!-- Settings Form -->
    <form action="" method="POST">
        <!-- Account Section -->
        <div class="card mb-20">
            <div class="sticker">Akun</div>
            <h3 class="mb-20" style="color: var(--bubblegum);"><i class="ph ph-user-circle"></i> Detail Profil</h3>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="input-field" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="input-field" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <div class="form-group">
                <label>Password Baru (kosongkan jika tidak ingin diubah)</label>
                <input type="password" name="new_password" class="input-field" placeholder="••••••••">
            </div>
        </div>

        <!-- Privacy & Safety -->
        <div class="card mb-20">
            <div class="sticker" style="background: var(--sky-blue);">Privasi</div>
            <h3 class="mb-20" style="color: var(--y2k-purple);"><i class="ph ph-shield-check"></i> Privasi & Keamanan</h3>
            
            <div class="flex-between mb-15">
                <div>
                    <p style="font-weight: 700; margin: 0; color: var(--text-main);">Akun Privat</p>
                    <p style="font-size: 11px; margin: 0;">Hanya teman yang bisa melihat postinganmu.</p>
                </div>
                <div class="toggle-switch <?php echo ($user['is_private'] ? 'active' : ''); ?>" data-input="is_private"></div>
                <input type="checkbox" name="is_private" id="is_private" <?php echo ($user['is_private'] ? 'checked' : ''); ?> style="display: none;">
            </div>

            <div class="flex-between mb-15">
                <div>
                    <p style="font-weight: 700; margin: 0; color: var(--text-main);">Status Aktivitas</p>
                    <p style="font-size: 11px; margin: 0;">Izinkan orang lain melihat saat kamu online.</p>
                </div>
                <div class="toggle-switch <?php echo ($user['show_activity'] ? 'active' : ''); ?>" data-input="show_activity"></div>
                <input type="checkbox" name="show_activity" id="show_activity" <?php echo ($user['show_activity'] ? 'checked' : ''); ?> style="display: none;">
            </div>
        </div>

        <button type="submit" name="update_account" class="btn btn-primary mt-10 mb-20">Simpan Semua Perubahan</button>
    </form>

    <!-- Notifications -->
    <div class="card mb-20">
        <div class="sticker" style="background: var(--soft-mint);">Notif</div>
        <h3 class="mb-20" style="color: var(--y2k-purple);"><i class="ph ph-bell-ringing"></i> Notifikasi</h3>
        
        <div class="flex-between mb-15">
            <p style="font-weight: 700; margin: 0; color: var(--text-main);">Notifikasi Pesan</p>
            <div class="toggle-switch active"></div>
        </div>
        <div class="flex-between mb-15">
            <p style="font-weight: 700; margin: 0; color: var(--text-main);">Permintaan Pertemanan</p>
            <div class="toggle-switch active"></div>
        </div>
    </div>

    <!-- Danger Zone -->
    <div class="card mb-20" style="border-color: #ff4d4d; background: #fff5f5;">
        <h3 class="mb-20" style="color: #ff4d4d;"><i class="ph ph-warning-octagon"></i> Zona Bahaya</h3>
        <button class="btn btn-outline" style="border-color: #ff4d4d; color: #ff4d4d;" onclick="alert('Fitur hapus akun akan segera hadir!')">Hapus Akun Permanen</button>
        <p style="font-size: 11px; text-align: center; margin-top: 10px; color: #ff8080;">Aksi ini tidak dapat dibatalkan.</p>
    </div>

    <div style="text-align: center; padding: 20px 0 40px;">
        <p style="font-size: 12px; color: var(--gray-dark);">Velora App v1.5.0</p>
        <p style="font-size: 10px; color: var(--dreamy-lavender); font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Made with 💖 for Velora Users</p>
    </div>
</div>

<style>
    .toggle-switch {
        width: 44px;
        height: 24px;
        background: #e0e0e0;
        border-radius: 20px;
        position: relative;
        cursor: pointer;
        transition: 0.3s;
        border: 2px solid var(--y2k-purple);
    }
    .toggle-switch::after {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        background: white;
        border-radius: 50%;
        top: 2px;
        left: 2px;
        transition: 0.3s;
        border: 1.5px solid var(--y2k-purple);
    }
    .toggle-switch.active {
        background: var(--candy-pink);
    }
    .toggle-switch.active::after {
        left: 22px;
    }
</style>

<script>
    document.querySelectorAll('.toggle-switch').forEach(toggle => {
        toggle.addEventListener('click', () => {
            toggle.classList.toggle('active');
            const inputId = toggle.getAttribute('data-input');
            const checkbox = document.getElementById(inputId);
            checkbox.checked = toggle.classList.contains('active');
        });
    });
</script>

<?php include 'includes/navbar.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
