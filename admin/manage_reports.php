<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin'){
    header("Location: ../login.php");
    exit();
}

// Handle Dismiss Report
if(isset($_GET['dismiss'])){
    $id = mysqli_real_escape_string($conn, $_GET['dismiss']);
    mysqli_query($conn, "DELETE FROM reports WHERE id = '$id'");
    header("Location: manage_reports.php");
    exit();
}

// Handle Delete Reported Post
if(isset($_GET['delete_post'])){
    $post_id = mysqli_real_escape_string($conn, $_GET['delete_post']);
    mysqli_query($conn, "DELETE FROM posts WHERE id = '$post_id'");
    // Reports will be deleted automatically due to CASCADE
    header("Location: manage_reports.php");
    exit();
}

$reports = mysqli_query($conn, "
    SELECT r.*, u.username as reporter_name, p.content as post_content, p.id as post_id, owner.username as owner_name 
    FROM reports r 
    JOIN users u ON r.reporter_id = u.id 
    JOIN posts p ON r.post_id = p.id 
    JOIN users owner ON p.user_id = owner.id
    ORDER BY r.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reports | Velora Admin</title>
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
        th { background: #f39c12; color: white; font-weight: 800; text-transform: uppercase; font-size: 12px; }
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
            <a href="manage_content.php" class="nav-link"><i class="ph ph-article"></i> Konten</a>
            <a href="manage_reports.php" class="nav-link active"><i class="ph ph-warning"></i> Laporan</a>
            <a href="../home.php" class="nav-link" style="margin-top: 50px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;"><i class="ph ph-house"></i> Kembali ke App</a>
        </nav>
    </div>

    <div class="admin-main">
        <h1 style="color: var(--white); text-shadow: 4px 4px var(--electric-purple); margin-bottom: 30px;">Manajemen Laporan</h1>
        
        <?php if(mysqli_num_rows($reports) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Pelapor</th>
                    <th>Postingan (Pemilik)</th>
                    <th>Alasan</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($r = mysqli_fetch_assoc($reports)): ?>
                <tr>
                    <td><span style="font-weight: 700;"><?php echo htmlspecialchars($r['reporter_name']); ?></span></td>
                    <td>
                        <div style="font-size: 12px; color: var(--gray-dark); margin-bottom: 4px;">Oleh: <b><?php echo htmlspecialchars($r['owner_name']); ?></b></div>
                        <div style="font-style: italic;"><?php echo substr(htmlspecialchars($r['post_content']), 0, 40) . '...'; ?></div>
                    </td>
                    <td><span style="padding: 4px 8px; border-radius: 6px; background: #fff3cd; color: #856404; font-size: 10px; font-weight: 800;"><?php echo strtoupper($r['reason']); ?></span></td>
                    <td><?php echo date('d/m/Y', strtotime($r['created_at'])); ?></td>
                    <td>
                        <a href="?delete_post=<?php echo $r['post_id']; ?>" class="action-btn" style="background: #ff4d4d; color: white;" onclick="return confirm('Hapus postingan ini?')">Hapus Post</a>
                        <a href="?dismiss=<?php echo $r['id']; ?>" class="action-btn" style="background: #2ecc71; color: white;">Abaikan</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div style="text-align: center; padding: 40px; background: rgba(255,255,255,0.1); border-radius: 12px;">
                <i class="ph ph-shield-check" style="font-size: 48px; color: var(--neon-cyan);"></i>
                <p style="margin-top: 10px;">Tidak ada laporan masuk. Komunitas aman!</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
