<?php
session_start();
include 'config/database.php';

$error = "";
$success = "";

if(isset($_POST['register'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Logika Token Admin
    $admin_token = $_POST['admin_token'];
    $role = ($admin_token === 'VELADM') ? 'admin' : 'user';

    // Cek apakah email atau username sudah ada
    $check_query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' OR username='$username'");
    if(mysqli_num_rows($check_query) > 0){
        $error = "Username atau Email sudah terdaftar!";
    } else {
        $query = mysqli_query($conn, "INSERT INTO users(username, email, password, role) VALUES('$username', '$email', '$password', '$role')");
        if($query){
            $success = "Akun " . ($role === 'admin' ? 'Admin ' : '') . "berhasil dibuat! Silakan login.";
            header("refresh:2;url=login.php");
        } else {
            $error = "Gagal mendaftar, coba lagi.";
        }
    }
}

include 'includes/header.php'; 
?>

<div class="app-container" style="display: flex; flex-direction: column; min-height: 100vh; justify-content: center;">
    <div class="text-center mb-10">
        <h1 class="mb-10">Mulai Perjalananmu</h1>
        <p>Bergabunglah dengan ribuan mahasiswa lainnya.</p>
    </div>

    <div class="card mt-20">
        <?php if($error): ?>
            <p style="color: #ff4d4d; text-align: center; margin-bottom: 15px; font-weight: 500;"><?php echo $error; ?></p>
        <?php endif; ?>
        <?php if($success): ?>
            <p style="color: #2ecc71; text-align: center; margin-bottom: 15px; font-weight: 500;"><?php echo $success; ?></p>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Nama Pengguna</label>
                <input type="text" name="username" class="input-field" placeholder="pilih nama yang unik" required>
            </div>
            <div class="form-group">
                <label>Alamat Email</label>
                <input type="email" name="email" class="input-field" placeholder="nama@email.com" required>
            </div>
            <div class="form-group">
                <label>Kata Sandi</label>
                <input type="password" name="password" class="input-field" placeholder="••••••••" required>
            </div>
            <div class="form-group">
                <label>Admin Token (Opsional)</label>
                <input type="password" name="admin_token" class="input-field" placeholder="Masukkan kode jika ada">
            </div>
            <button type="submit" name="register" class="btn btn-primary mt-20">Buat Akun</button>
        </form>
    </div>

    <p class="text-center mt-20">
        Sudah punya akun? <a href="login.php" style="color: var(--primary-blue); font-weight: 600; text-decoration: none;">Masuk</a>
    </p>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>
