// Velora App Logic
document.addEventListener('DOMContentLoaded', () => {
    console.log('Velora App Initialized');
    
    // Splash Screen Transition
    const splash = document.getElementById('splash-screen');
    if (splash) {
        setTimeout(() => {
            splash.style.opacity = '0';
            setTimeout(() => {
                window.location.href = 'login.php';
            }, 500);
        }, 2500);
    }
    
    // Modal Logic
    const openModal = (modalId) => {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    };
    
    const closeModal = (modalId) => {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    };
    
    // Attach close event to overlays
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) {
                overlay.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });
    });
    
    window.Velora = {
        openModal,
        closeModal
    };
});

// Swipe Logic (Simplified for Discover Page)
function initSwipe() {
    const cards = document.querySelectorAll('.swipe-card');
    let startX = 0;
    
    cards.forEach(card => {
        card.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
        });
        
        card.addEventListener('touchmove', (e) => {
            const moveX = e.touches[0].clientX - startX;
            card.style.transform = `translateX(${moveX}px) rotate(${moveX / 10}deg)`;
        });
        
        card.addEventListener('touchend', (e) => {
            const endX = e.changedTouches[0].clientX;
            const diffX = endX - startX;
            
            if (Math.abs(diffX) > 100) {
                // Swipe Action
                card.style.transition = 'all 0.5s ease';
                card.style.transform = `translateX(${diffX > 0 ? 1000 : -1000}px) rotate(${diffX / 5}deg)`;
                setTimeout(() => card.remove(), 500);
            } else {
                // Reset
                card.style.transition = 'all 0.3s ease';
                card.style.transform = 'none';
            }
        });
    });
}
