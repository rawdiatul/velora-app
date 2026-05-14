<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin'){
    header("Location: ../login.php");
    exit();
}

// Handle Delete User
if(isset($_GET['delete'])){
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    // Don't delete yourself
    if($id != $_SESSION['user']['id']){
        mysqli_query($conn, "DELETE FROM users WHERE id = '$id'");
    }
    header("Location: manage_users.php");
    exit();
}

// Handle Promote/Demote
if(isset($_GET['toggle_role'])){
    $id = mysqli_real_escape_string($conn, $_GET['toggle_role']);
    $user_query = mysqli_query($conn, "SELECT role FROM users WHERE id = '$id'");
    $u = mysqli_fetch_assoc($user_query);
    $new_role = ($u['role'] == 'admin') ? 'user' : 'admin';
    
    if($id != $_SESSION['user']['id']){
        mysqli_query($conn, "UPDATE users SET role = '$new_role' WHERE id = '$id'");
    }
    header("Location: manage_users.php");
    exit();
}

// Handle Toggle Ban
if(isset($_GET['toggle_ban'])){
    $id = mysqli_real_escape_string($conn, $_GET['toggle_ban']);
    $user_query = mysqli_query($conn, "SELECT is_banned FROM users WHERE id = '$id'");
    $u = mysqli_fetch_assoc($user_query);
    $new_status = ($u['is_banned'] == 1) ? 0 : 1;
    
    if($id != $_SESSION['user']['id']){
        mysqli_query($conn, "UPDATE users SET is_banned = '$new_status' WHERE id = '$id'");
    }
    header("Location: manage_users.php");
    exit();
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | Velora Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        body { background: var(--cyber-black); color: var(--white); background-image: none; }
        .admin-sidebar { width: 260px; height: 100vh; background: var(--cyber-black); border-right: 2px solid var(--primary-pink); padding: 30px; position: fixed; }
        .admin-main { margin-left: 260px; padding: 40px; }
        .nav-link { display: flex; align-items: center; gap: 12px; color: var(--white); text-decoration: none; padding: 12px; border-radius: 8px; margin-bottom: 10px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background: var(--primary-pink); color: var(--white); box-shadow: 4px 4px 0 var(--white); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: var(--white); color: var(--cyber-black); border-radius: 12px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid var(--soft-lavender); }
        th { background: var(--neon-cyan); font-weight: 800; text-transform: uppercase; font-size: 12px; }
        .action-btn { padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: 800; border: 2px solid var(--cyber-black); }
    </style>
</head>
<body>
    <div class="admin-sidebar">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 40px;">
            <div style="width: 35px; height: 35px; background: var(--primary-pink); border-radius: 8px;"></div>
            <h2 style="font-size: 20px;">VELORA <span style="color: var(--neon-cyan);">ADM</span></h2>
        </div>
        <nav>
            <a href="dashboard.php" class="nav-link"><i class="ph ph-chart-pie"></i> Dashboard</a>
            <a href="manage_users.php" class="nav-link active"><i class="ph ph-users"></i> Pengguna</a>
            <a href="manage_content.php" class="nav-link"><i class="ph ph-article"></i> Konten</a>
            <a href="manage_reports.php" class="nav-link"><i class="ph ph-warning"></i> Laporan</a>
            <a href="../home.php" class="nav-link" style="margin-top: 50px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;"><i class="ph ph-house"></i> Kembali ke App</a>
        </nav>
    </div>

    <div class="admin-main">
        <h1 style="color: var(--white); text-shadow: 4px 4px var(--electric-purple); margin-bottom: 30px;">Manajemen Pengguna</h1>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($u = mysqli_fetch_assoc($users)): ?>
                <tr>
                    <td>#<?php echo $u['id']; ?></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <img src="../<?php echo $u['profile_picture'] ?? 'assets/img/default-avatar.png'; ?>" style="width: 30px; height: 30px; border-radius: 50%;">
                            <span style="font-weight: 700;"><?php echo htmlspecialchars($u['username']); ?></span>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                    <td>
                        <span style="padding: 4px 8px; border-radius: 6px; background: <?php echo $u['role'] == 'admin' ? 'var(--primary-pink)' : 'var(--soft-lavender)'; ?>; color: <?php echo $u['role'] == 'admin' ? 'white' : 'black'; ?>; font-size: 10px; font-weight: 800;"><?php echo strtoupper($u['role']); ?></span>
                        <?php if($u['is_banned']): ?>
                            <span style="padding: 4px 8px; border-radius: 6px; background: #ff4d4d; color: white; font-size: 10px; font-weight: 800; margin-left: 5px;">BANNED</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($u['id'] != $_SESSION['user']['id']): ?>
                            <a href="?toggle_role=<?php echo $u['id']; ?>" class="action-btn" style="background: var(--neon-cyan); color: black;">Ubah Role</a>
                            <a href="?toggle_ban=<?php echo $u['id']; ?>" class="action-btn" style="background: <?php echo $u['is_banned'] ? '#2ecc71' : '#f39c12'; ?>; color: white;"><?php echo $u['is_banned'] ? 'Unban' : 'Ban'; ?></a>
                            <a href="?delete=<?php echo $u['id']; ?>" class="action-btn" style="background: #ff4d4d; color: white;" onclick="return confirm('Hapus user ini?')">Hapus</a>
                        <?php else: ?>
                            <span style="font-size: 11px; font-style: italic; color: var(--gray-dark);">Anda sendiri</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
