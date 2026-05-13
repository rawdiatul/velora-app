<?php
session_start();
include 'config/database.php';
include 'includes/header.php';

// Auto redirect logic
$target = isset($_SESSION['user']) ? 'home.php' : 'login.php';
?>
<div class="splash-container" id="splash-screen">
    <div class="logo-wrapper">
        <div class="logo-icon"></div>
    </div>
    <h1 style="font-size: 40px; letter-spacing: -1px;">Velora</h1>
    <p style="margin-top: 8px; color: var(--soft-blue); font-weight: 500;">Your Cozy Social Vibe</p>

    <?php 
    if(isset($conn) && $conn) {
        echo "<p style='color: #4CAF50; font-weight: 600;'>Database Connected 🌌</p>";
    } else {
        echo "<p style='color: #FF5252; font-weight: 600;'>Database Connection Failed ❌</p>";
    }
    ?>

</div>

<script src="assets/js/main.js"></script>
<script>
    // Redirect after splash
    setTimeout(() => {
        window.location.href = '<?php echo $target; ?>';
    }, 2000);
</script>
</body>
</html>
