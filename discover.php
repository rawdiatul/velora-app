<?php 
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$user_id = $user['id'];

// Fetch other users
$others_query = mysqli_query($conn, "SELECT * FROM users WHERE id != '$user_id' ORDER BY RAND() LIMIT 5");

include 'includes/header.php'; 
?>

<div class="app-container" style="overflow: hidden; height: 100vh;">
    <header class="flex-between">
        <h2 style="font-size: 28px;">Jelajah</h2>
        <i class="ph ph-sliders" style="font-size: 24px; color: var(--primary-blue);"></i>
    </header>

    <!-- Search Bar -->
    <div class="search-container">
        <i class="ph ph-magnifying-glass search-icon"></i>
        <input type="text" id="userSearch" class="search-input" placeholder="Cari teman baru..." onkeyup="searchUsers(this.value)">
    </div>

    <!-- Search Results (Hidden by default) -->
    <div id="searchResults" style="display: none; position: absolute; top: 140px; left: 20px; right: 20px; z-index: 100; background: var(--warm-cream); min-height: 100px; padding-bottom: 20px;">
        <!-- Results will be injected here -->
    </div>

    <div class="swipe-container" id="swipeContainer">
        <?php if(mysqli_num_rows($others_query) > 0): ?>
            <?php 
            $i = 0;
            while($other = mysqli_fetch_assoc($others_query)): 
                $i++;
                $zIndex = 10 - $i;
                $transform = $i > 1 ? "scale(0.95) translateY(20px)" : "";
            ?>
            <!-- User Card -->
            <div class="swipe-card" style="z-index: <?php echo $zIndex; ?>; <?php echo $transform ? 'transform: '.$transform.';' : ''; ?>">
                <div style="width: 100%; height: 65%; background: <?php echo $other['profile_picture'] ? 'url('.$other['profile_picture'].')' : 'linear-gradient(to bottom, var(--pale-sky), var(--soft-blue))'; ?>; background-size: cover; background-position: center;">
                    <?php if(!$other['profile_picture']): ?>
                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: var(--white);">
                            <i class="ph ph-user-circle" style="font-size: 120px; opacity: 0.5;"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="swipe-info">
                    <h2 style="font-size: 32px;"><?php echo htmlspecialchars($other['username']); ?></h2>
                    <p style="font-weight: 500; color: var(--primary-blue); margin-bottom: 8px;"><?php echo htmlspecialchars($other['hobbies'] ?? 'New Member'); ?></p>
                    <p style="font-size: 14px; line-height: 1.4;"><?php echo htmlspecialchars($other['bio'] ?? 'Halo! Mari berteman di Velora ✨'); ?></p>
                    
                    <div class="tag-cloud">
                        <?php 
                        $tags = explode(',', $other['music_taste'] ?? '');
                        foreach($tags as $tag): if(trim($tag)):
                        ?>
                            <span class="tag">#<?php echo htmlspecialchars(trim($tag)); ?></span>
                        <?php endif; endforeach; ?>
                    </div>
                    
                    <div style="display: flex; justify-content: center; gap: 20px; margin-top: 24px;">
                        <div style="width: 60px; height: 60px; border-radius: 50%; background: var(--warm-cream); border: 1px solid var(--pale-sky); display: flex; align-items: center; justify-content: center; color: var(--gray-dark); box-shadow: 0 4px 12px var(--shadow); cursor: pointer;" onclick="nextCard()">
                            <i class="ph ph-x" style="font-size: 28px;"></i>
                        </div>
                        <div style="width: 60px; height: 60px; border-radius: 50%; background: var(--primary-blue); display: flex; align-items: center; justify-content: center; color: var(--white); box-shadow: 0 8px 20px rgba(51, 78, 172, 0.3); cursor: pointer;" onclick="window.location.href='messages.php?user_id=<?php echo $other['id']; ?>'">
                            <i class="ph ph-heart" style="font-size: 28px;"></i>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="text-center" style="margin-top: 100px;">
                <p style="color: var(--soft-blue);">Tidak ada pengguna lain ditemukan.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/navbar.php'; ?>
<script src="assets/js/main.js"></script>
<script>
    function searchUsers(query) {
        const resultsDiv = document.getElementById('searchResults');
        const swipeContainer = document.getElementById('swipeContainer');
        
        if (query.length < 1) {
            resultsDiv.style.display = 'none';
            swipeContainer.style.opacity = '1';
            return;
        }

        resultsDiv.style.display = 'block';
        swipeContainer.style.opacity = '0.1';

        fetch(`search_users.php?query=${encodeURIComponent(query)}`)
            .then(response => response.text())
            .then(data => {
                resultsDiv.innerHTML = data;
            });
    }

    function friendAction(targetId, action, btn) {
        const formData = new FormData();
        formData.append('target_id', targetId);
        formData.append('action', action);

        fetch('search_users.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            if (data.includes('success')) {
                if (action === 'add') {
                    btn.parentElement.innerHTML = '<span style="font-size: 12px; color: var(--soft-blue); font-weight: 600;">Pending</span>';
                } else if (action === 'accept') {
                    btn.parentElement.innerHTML = '<i class="ph-fill ph-check-circle" style="color: #2ecc71; font-size: 20px;"></i>';
                }
            }
        });
    }

    function nextCard() {
        const cards = document.querySelectorAll('.swipe-card');
        if (cards.length > 0) {
            cards[0].style.transform = 'translateX(-150%) rotate(-20deg)';
            cards[0].style.opacity = '0';
            setTimeout(() => {
                cards[0].remove();
                if (document.querySelectorAll('.swipe-card').length > 0) {
                    document.querySelectorAll('.swipe-card')[0].style.transform = 'scale(1) translateY(0)';
                }
            }, 300);
        }
    }
</script>
</body>
</html>

<?php include 'includes/navbar.php'; ?>
<script src="assets/js/main.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', initSwipe);
</script>
</body>
</html>
