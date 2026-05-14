<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin'){
    header("Location: ../login.php");
    exit();
}

// Handle Delete Post
if(isset($_GET['delete_post'])){
    $id = mysqli_real_escape_string($conn, $_GET['delete_post']);
    mysqli_query($conn, "DELETE FROM posts WHERE id = '$id'");
    header("Location: manage_content.php");
    exit();
}

// Handle Delete Circle
if(isset($_GET['delete_circle'])){
    $id = mysqli_real_escape_string($conn, $_GET['delete_circle']);
    mysqli_query($conn, "DELETE FROM circles WHERE id = '$id'");
    mysqli_query($conn, "DELETE FROM circle_members WHERE circle_id = '$id'");
    mysqli_query($conn, "DELETE FROM circle_messages WHERE circle_id = '$id'");
    header("Location: manage_content.php");
    exit();
}

$posts = mysqli_query($conn, "SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id ORDER BY created_at DESC");
$circles = mysqli_query($conn, "SELECT * FROM circles ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Content | Velora Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        body { background: var(--cyber-black); color: var(--white); background-image: none; }
        .admin-sidebar { width: 260px; height: 100vh; background: var(--cyber-black); border-right: 2px solid var(--primary-pink); padding: 30px; position: fixed; }
        .admin-main { margin-left: 260px; padding: 40px; }
        .nav-link { display: flex; align-items: center; gap: 12px; color: var(--white); text-decoration: none; padding: 12px; border-radius: 8px; margin-bottom: 10px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background: var(--primary-pink); color: var(--white); box-shadow: 4px 4px 0 var(--white); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: var(--white); color: var(--cyber-black); border-radius: 12px; overflow: hidden; margin-bottom: 40px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid var(--soft-lavender); }
        th { background: var(--electric-purple); color: white; font-weight: 800; text-transform: uppercase; font-size: 12px; }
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
            <a href="manage_users.php" class="nav-link"><i class="ph ph-users"></i> Pengguna</a>
            <a href="manage_content.php" class="nav-link active"><i class="ph ph-article"></i> Konten</a>
            <a href="manage_reports.php" class="nav-link"><i class="ph ph-warning"></i> Laporan</a>
            <a href="../home.php" class="nav-link" style="margin-top: 50px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;"><i class="ph ph-house"></i> Kembali ke App</a>
        </nav>
    </div>

    <div class="admin-main">
        <h1 style="color: var(--white); text-shadow: 4px 4px var(--electric-purple); margin-bottom: 30px;">Manajemen Konten</h1>
        
        <h3 style="color: var(--primary-pink);">Daftar Postingan</h3>
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Konten</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($p = mysqli_fetch_assoc($posts)): ?>
                <tr>
                    <td style="font-weight: 700;"><?php echo htmlspecialchars($p['username']); ?></td>
                    <td><?php echo substr(htmlspecialchars($p['content']), 0, 50) . '...'; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($p['created_at'])); ?></td>
                    <td>
                        <a href="?delete_post=<?php echo $p['id']; ?>" class="action-btn" style="background: #ff4d4d; color: white;" onclick="return confirm('Hapus postingan ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h3 style="color: var(--neon-cyan);">Daftar Lingkaran (Circles)</h3>
        <table>
            <thead>
                <tr>
                    <th>Nama Lingkaran</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($c = mysqli_fetch_assoc($circles)): ?>
                <tr>
                    <td style="font-weight: 700;"><?php echo htmlspecialchars($c['circle_name']); ?></td>
                    <td><span style="padding: 4px 8px; border-radius: 6px; background: var(--soft-lavender); font-size: 10px; font-weight: 800;"><?php echo strtoupper($c['category']); ?></span></td>
                    <td><?php echo date('d/m/Y', strtotime($c['created_at'])); ?></td>
                    <td>
                        <a href="?delete_circle=<?php echo $c['id']; ?>" class="action-btn" style="background: #ff4d4d; color: white;" onclick="return confirm('Hapus lingkaran ini? Semua data di dalamnya akan hilang.')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
