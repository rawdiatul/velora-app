<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="bottom-nav">
    <a href="home.php" class="nav-item <?php echo ($current_page == 'home.php') ? 'active' : ''; ?>">
        <i class="ph-fill ph-house"></i>
        <span>Beranda</span>
    </a>
    <a href="discover.php" class="nav-item <?php echo ($current_page == 'discover.php') ? 'active' : ''; ?>">
        <i class="ph-fill ph-compass"></i>
        <span>Jelajah</span>
    </a>
    <a href="messages.php" class="nav-item <?php echo ($current_page == 'messages.php') ? 'active' : ''; ?>">
        <i class="ph-fill ph-chat-circle-dots"></i>
        <span>Pesan</span>
    </a>
    <a href="communities.php" class="nav-item <?php echo ($current_page == 'communities.php') ? 'active' : ''; ?>">
        <i class="ph-fill ph-users-three"></i>
        <span>Lingkaran</span>
    </a>
    <a href="profile.php" class="nav-item <?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>">
        <i class="ph-fill ph-user"></i>
        <span>Profil</span>
    </a>
</nav>
