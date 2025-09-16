<?php
// admin-sidebar.php
// This file contains the HTML for the admin dashboard sidebar.
// Accepts $activeMenu variable to highlight the current page/menu.
if (!isset($activeMenu)) $activeMenu = '';
?>
<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <img src="lak.jpg" alt="Logo" height="30">
        <span class="logo-text">Lakshana Sri</span>
    </div>
    <div class="sidebar-menu">
        <a href="dashboard.php" class="menu-item <?= ($activeMenu === 'dashboard' ? 'active' : '') ?>">
            <span class="menu-icon"><i class="fas fa-home"></i></span>
            <span class="menu-text">Dashboard</span>
        </a>
        <a href="course-management.php" class="menu-item <?= ($activeMenu === 'course' ? 'active' : '') ?>">
            <span class="menu-icon"><i class="fas fa-book"></i></span>
            <span class="menu-text">Course Manage</span>
        </a>
        <a href="admission-management.php" class="menu-item <?= ($activeMenu === 'admission' ? 'active' : '') ?>">
            <span class="menu-icon"><i class="fas fa-user-graduate"></i></span>
            <span class="menu-text">Admission Manage</span>
        </a>
        <a href="admin-contact.php" class="menu-item <?= ($activeMenu === 'contact' ? 'active' : '') ?>">
            <span class="menu-icon"><i class="fas fa-envelope"></i></span>
            <span class="menu-text">Contact Manage</span>
        </a>
        <a href="admin-testimonial.php" class="menu-item <?= ($activeMenu === 'testimonial' ? 'active' : '') ?>">
            <span class="menu-icon"><i class="fas fa-star"></i></span>
            <span class="menu-text">Testimonial Manage</span>
        </a>
        <a href="gallery-management.php" class="menu-item <?= ($activeMenu === 'gallery' ? 'active' : '') ?>">
            <span class="menu-icon"><i class="fas fa-image"></i></span>
            <span class="menu-text">Gallery Manage</span>
        </a>
        <a href="scholarship-management.php" class="menu-item <?= ($activeMenu === 'scholarship' ? 'active' : '') ?>">
            <span class="menu-icon"><i class="fas fa-award"></i></span>
            <span class="menu-text">Scholarship Manage</span>
        </a>
        <a href="#" class="menu-item <?= ($activeMenu === 'reports' ? 'active' : '') ?>">
            <span class="menu-icon"><i class="fas fa-chart-bar"></i></span>
            <span class="menu-text">Reports & Analytics</span>
        </a>
        <a href="settings.php" class="menu-item <?= ($activeMenu === 'settings' ? 'active' : '') ?>">
            <span class="menu-icon"><i class="fas fa-cog"></i></span>
            <span class="menu-text">Settings</span>
        </a>
        <a href="logout.php" class="menu-item <?= ($activeMenu === 'logout' ? 'active' : '') ?>">
            <span class="menu-icon"><i class="fas fa-sign-out-alt"></i></span>
            <span class="menu-text">Logout</span>
        </a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle sidebar
        const toggleSidebar = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        const header = document.getElementById('header');
        const mainContent = document.getElementById('mainContent');
        const footer = document.getElementById('footer');

        if (toggleSidebar && sidebar && header && mainContent && footer) {
            toggleSidebar.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                header.classList.toggle('collapsed');
                mainContent.classList.toggle('collapsed');
                footer.classList.toggle('collapsed');
            });
        }

        // Fullscreen functionality
        const fullscreenBtn = document.getElementById('fullscreenBtn');
        if (fullscreenBtn) {
            fullscreenBtn.addEventListener('click', toggleFullscreen);
            function toggleFullscreen() {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen().catch(err => {
                        console.log(`Error attempting to enable fullscreen: ${err.message}`);
                    });
                    fullscreenBtn.innerHTML = '<i class="fas fa-compress"></i>';
                } else {
                    if (document.exitFullscreen) {
                        document.exitFullscreen();
                        fullscreenBtn.innerHTML = '<i class="fas fa-expand"></i>';
                    }
                }
            }
        }

        // Theme toggle functionality with localStorage
        const themeBtn = document.getElementById('themeBtn');
        if (themeBtn) {
            const prefersDarkScheme = window.matchMedia('(prefers-color-scheme: dark)');
            const currentTheme = localStorage.getItem('theme');
            if (currentTheme === 'dark' || (!currentTheme && prefersDarkScheme.matches)) {
                document.body.setAttribute('data-theme', 'dark');
                themeBtn.innerHTML = '<i class="fas fa-sun"></i>';
            } else {
                document.body.removeAttribute('data-theme');
                themeBtn.innerHTML = '<i class="fas fa-moon"></i>';
            }
            themeBtn.addEventListener('click', function() {
                let theme = document.body.getAttribute('data-theme');
                if (theme === 'dark') {
                    document.body.removeAttribute('data-theme');
                    localStorage.setItem('theme', 'light');
                    themeBtn.innerHTML = '<i class="fas fa-moon"></i>';
                } else {
                    document.body.setAttribute('data-theme', 'dark');
                    localStorage.setItem('theme', 'dark');
                    themeBtn.innerHTML = '<i class="fas fa-sun"></i>';
                }
            });
        }
    });
</script>