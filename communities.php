<?php 
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

// Handle Join Circle
if(isset($_POST['join_circle'])){
    $circle_id = mysqli_real_escape_string($conn, $_POST['circle_id']);
    mysqli_query($conn, "INSERT INTO circle_members (circle_id, user_id) VALUES ('$circle_id', '$user_id')");
    header("Location: circle_messages.php?id=$circle_id");
    exit();
}

// Fetch all circles (excluding joined)
$circles_query = mysqli_query($conn, "SELECT * FROM circles WHERE id NOT IN (SELECT circle_id FROM circle_members WHERE user_id = '$user_id')");

// Fetch my circles
$my_circles_query = mysqli_query($conn, "SELECT c.* FROM circles c JOIN circle_members cm ON c.id = cm.circle_id WHERE cm.user_id = '$user_id'");

include 'includes/header.php'; 
?>

<div class="app-container">
    <header class="flex-between mb-10">
        <h2 style="font-size: 28px;">Lingkaran</h2>
        <a href="create_circle.php" style="text-decoration: none;">
            <div style="width: 40px; height: 40px; background: var(--pale-sky); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--primary-blue);">
                <i class="ph ph-plus" style="font-size: 20px;"></i>
            </div>
        </a>
    </header>

    <!-- My Circles -->
    <?php if(mysqli_num_rows($my_circles_query) > 0): ?>
    <div class="mt-20">
        <h3 class="mb-10">Lingkaran Saya</h3>
        <div style="display: flex; gap: 16px; overflow-x: auto; padding-bottom: 10px; scrollbar-width: none;">
            <?php while($my_circle = mysqli_fetch_assoc($my_circles_query)): ?>
                <a href="circle_messages.php?id=<?php echo $my_circle['id']; ?>" style="text-decoration: none; color: inherit;">
                    <div style="min-width: 120px; text-align: center;">
                        <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--soft-blue), var(--primary-blue)); border-radius: 24px; margin: 0 auto 8px; display: flex; align-items: center; justify-content: center; color: var(--white); box-shadow: 0 8px 16px var(--shadow);">
                            <i class="ph-fill ph-circles-three" style="font-size: 32px;"></i>
                        </div>
                        <p style="font-size: 12px; font-weight: 600;"><?php echo htmlspecialchars($my_circle['circle_name']); ?></p>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Category Filters -->
    <div class="mt-20">
        <div style="display: flex; gap: 10px; overflow-x: auto; padding-bottom: 10px; scrollbar-width: none;">
            <span class="tag" style="background: var(--primary-blue); color: var(--white); padding: 8px 16px;">Semua</span>
            <span class="tag" style="background: var(--white); border: 1px solid var(--pale-sky); padding: 8px 16px;">Akademik</span>
            <span class="tag" style="background: var(--white); border: 1px solid var(--pale-sky); padding: 8px 16px;">Hobi</span>
            <span class="tag" style="background: var(--white); border: 1px solid var(--pale-sky); padding: 8px 16px;">Musik</span>
            <span class="tag" style="background: var(--white); border: 1px solid var(--pale-sky); padding: 8px 16px;">Olahraga</span>
        </div>
    </div>

    <!-- Circles List -->
    <div class="mt-20">
        <h3 class="mb-10">Temukan yang Baru</h3>
        <?php if(mysqli_num_rows($circles_query) > 0): ?>
            <?php while($circle = mysqli_fetch_assoc($circles_query)): ?>
                <div class="card" style="margin-bottom: 16px; padding: 0; overflow: hidden;">
                    <div style="width: 100%; height: 100px; background: linear-gradient(135deg, #7096D1, #334EAC);"></div>
                    <div style="padding: 16px; position: relative;">
                        <div style="width: 64px; height: 64px; background: var(--white); border-radius: 16px; position: absolute; top: -32px; left: 16px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px var(--shadow);">
                            <i class="ph-fill ph-circles-three" style="font-size: 32px; color: var(--primary-blue);"></i>
                        </div>
                        <div style="margin-top: 32px;">
                            <h4 style="font-weight: 700;"><?php echo htmlspecialchars($circle['circle_name']); ?></h4>
                            <p style="font-size: 13px; color: var(--gray-dark); margin-top: 4px;"><?php echo htmlspecialchars($circle['description']); ?></p>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 16px;">
                                <span style="font-size: 12px; font-weight: 600; color: var(--soft-blue);"><?php echo htmlspecialchars($circle['category']); ?></span>
                                <form action="" method="POST">
                                    <input type="hidden" name="circle_id" value="<?php echo $circle['id']; ?>">
                                    <button type="submit" name="join_circle" class="btn btn-primary" style="padding: 8px 20px; font-size: 13px; width: auto; border-radius: 12px;">Gabung</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center" style="color: var(--soft-blue);">Belum ada lingkaran baru untuk diikuti.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/navbar.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>

<?php include 'includes/navbar.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
