<?php
session_start();
include '../config/database.php';

// Security Check
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin'){
    header("Location: ../login.php");
    exit();
}

// Fetch Stats
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
$total_posts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM posts"))['total'];
$total_circles = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM circles"))['total'];
$total_messages = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM chats"))['total'];

// Recent Users
$recent_users = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC LIMIT 5");

// User Growth Data (Last 7 Days)
$growth_labels = [];
$growth_data = [];
for($i = 6; $i >= 0; $i--){
    $date = date('Y-m-d', strtotime("-$i days"));
    $display_date = date('d M', strtotime("-$i days"));
    $count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE DATE(created_at) = '$date'");
    $count = mysqli_fetch_assoc($count_query)['total'];
    
    $growth_labels[] = $display_date;
    $growth_data[] = $count;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Velora Admin | Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: var(--cyber-black); color: var(--white); background-image: none; }
        .admin-sidebar { width: 260px; height: 100vh; background: var(--cyber-black); border-right: 2px solid var(--primary-pink); padding: 30px; position: fixed; }
        .admin-main { margin-left: 260px; padding: 40px; }
        .stat-card { background: var(--white); color: var(--cyber-black); padding: 25px; border-radius: 16px; border: 3px solid var(--neon-cyan); box-shadow: 8px 8px 0 var(--neon-cyan); }
        .nav-link { display: flex; align-items: center; gap: 12px; color: var(--white); text-decoration: none; padding: 12px; border-radius: 8px; margin-bottom: 10px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background: var(--primary-pink); color: var(--white); box-shadow: 4px 4px 0 var(--white); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: var(--white); color: var(--cyber-black); border-radius: 12px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid var(--soft-lavender); }
        th { background: var(--neon-cyan); font-weight: 800; text-transform: uppercase; font-size: 12px; }
    </style>
</head>
<body>
    <div class="admin-sidebar">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 40px;">
            <div style="width: 35px; height: 35px; background: var(--primary-pink); border-radius: 8px;"></div>
            <h2 style="font-size: 20px;">VELORA <span style="color: var(--neon-cyan);">ADM</span></h2>
        </div>
        <nav>
            <a href="dashboard.php" class="nav-link active"><i class="ph ph-chart-pie"></i> Dashboard</a>
            <a href="manage_users.php" class="nav-link"><i class="ph ph-users"></i> Pengguna</a>
            <a href="manage_content.php" class="nav-link"><i class="ph ph-article"></i> Konten</a>
            <a href="manage_reports.php" class="nav-link"><i class="ph ph-warning"></i> Laporan</a>
            <a href="../home.php" class="nav-link" style="margin-top: 50px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;"><i class="ph ph-house"></i> Kembali ke App</a>
        </nav>
    </div>

    <div class="admin-main">
        <h1 style="color: var(--white); text-shadow: 4px 4px var(--electric-purple); margin-bottom: 30px;">Dashboard Pusat</h1>
        
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 25px;">
            <div class="stat-card">
                <span style="font-size: 12px; font-weight: 800; color: var(--electric-purple);">TOTAL USER</span>
                <h2 style="font-size: 32px; margin-top: 5px;"><?php echo $total_users; ?></h2>
            </div>
            <div class="stat-card" style="border-color: var(--primary-pink); box-shadow: 8px 8px 0 var(--primary-pink);">
                <span style="font-size: 12px; font-weight: 800; color: var(--primary-pink);">POSTINGAN</span>
                <h2 style="font-size: 32px; margin-top: 5px;"><?php echo $total_posts; ?></h2>
            </div>
            <div class="stat-card" style="border-color: var(--lime-green); box-shadow: 8px 8px 0 var(--lime-green);">
                <span style="font-size: 12px; font-weight: 800; color: var(--lime-green);">LINGKARAN</span>
                <h2 style="font-size: 32px; margin-top: 5px;"><?php echo $total_circles; ?></h2>
            </div>
            <div class="stat-card" style="border-color: var(--electric-purple); box-shadow: 8px 8px 0 var(--electric-purple);">
                <span style="font-size: 12px; font-weight: 800; color: var(--electric-purple);">PESAN</span>
                <h2 style="font-size: 32px; margin-top: 5px;"><?php echo $total_messages; ?></h2>
            </div>
        </div>

        <!-- Growth Chart -->
        <div style="margin-top: 40px; background: var(--white); padding: 30px; border-radius: 20px; border: 3px solid var(--primary-pink); box-shadow: 8px 8px 0 var(--primary-pink);">
            <h3 style="color: var(--cyber-black); margin-bottom: 20px;">Pertumbuhan Pengguna (7 Hari Terakhir)</h3>
            <canvas id="growthChart" style="width: 100%; height: 250px;"></canvas>
        </div>

        <div style="margin-top: 50px;">
            <h3 style="color: var(--neon-cyan);">Pendaftaran Terbaru</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Tanggal Gabung</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($u = mysqli_fetch_assoc($recent_users)): ?>
                    <tr>
                        <td>#<?php echo $u['id']; ?></td>
                        <td style="font-weight: 700;"><?php echo htmlspecialchars($u['username']); ?></td>
                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                        <td><span style="padding: 4px 8px; border-radius: 6px; background: <?php echo $u['role'] == 'admin' ? 'var(--primary-pink)' : 'var(--soft-lavender)'; ?>; color: <?php echo $u['role'] == 'admin' ? 'white' : 'black'; ?>; font-size: 10px; font-weight: 800;"><?php echo strtoupper($u['role']); ?></span></td>
                        <td><?php echo date('d/m/Y', strtotime($u['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('growthChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($growth_labels); ?>,
                datasets: [{
                    label: 'User Baru',
                    data: <?php echo json_encode($growth_data); ?>,
                    borderColor: '#FF85A1',
                    backgroundColor: 'rgba(255, 133, 161, 0.1)',
                    borderWidth: 4,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#FF85A1',
                    pointBorderColor: '#fff',
                    pointRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    </script>
</body>
</html>
