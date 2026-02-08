<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <span class="logo-text">Admin Panel</span>
        <button class="toggle-btn mobile-only" id="sidebarToggle" onclick="toggleSidebar()">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <div class="nav-links">
        <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
        </a>
        <a href="project_form.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'project_form.php' ? 'active' : ''; ?>">
            <i class="fas fa-briefcase"></i> <span>Add Project</span>
        </a>
        <a href="blog_posts.php" class="<?php echo strpos(basename($_SERVER['PHP_SELF']), 'blog') !== false ? 'active' : ''; ?>">
            <i class="fas fa-file-alt"></i> <span>Blog Posts</span>
        </a>
        <a href="experience.php" class="<?php echo strpos(basename($_SERVER['PHP_SELF']), 'experience') !== false ? 'active' : ''; ?>">
            <i class="fas fa-history"></i> <span>Experience</span>
        </a>
        <a href="settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
            <i class="fas fa-cog"></i> <span>Settings</span>
        </a>
        <a href="../public/index.php" target="_blank" style="margin-top:auto; color:var(--primary-color);">
            <i class="fas fa-external-link-alt"></i> <span>View Site</span>
        </a>
        <a href="index.php?logout=true" style="color: var(--danger-color, #ff4d4d);">
            <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
        </a>
    </div>
</nav>

<!-- Helper script for mobile toggle if not present -->
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const content = document.querySelector('.main-content');
        const overlay = document.querySelector('.sidebar-overlay') || createOverlay();

        if (window.innerWidth <= 768) {
            // Mobile: Toggle Active State
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        } else {
            // Desktop: Toggle Collapsed State
            if (sidebar) sidebar.classList.toggle('collapsed');
            if (content) content.classList.toggle('expanded');
        }
    }

    function createOverlay() {
        const overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';
        overlay.onclick = toggleSidebar; // Close when clicked
        document.body.appendChild(overlay);
        return overlay;
    }
</script>