// This file contains shared logic that might be used across dashboard views
document.addEventListener('DOMContentLoaded', () => {
    // Check for notifications
    const notificationBell = document.querySelector('.notifications');
    if (notificationBell) {
        notificationBell.addEventListener('click', () => {
            showToast('You have no new notifications', 'info');
        });
    }

    // Handle mobile sidebar swipe or better toggle
    const sidebar = document.querySelector('.sidebar');
    const content = document.querySelector('.main-content');
    
    if (window.innerWidth < 768) {
        content.addEventListener('click', () => {
            if (sidebar.classList.contains('open')) {
                sidebar.classList.remove('open');
            }
        });
    }
});
