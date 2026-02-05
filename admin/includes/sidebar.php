<div class="sidebar">
    <div class="sidebar-header">
        <a href="index.php" class="logo">PORTFOLIO<span>.</span></a>
        <button id="close-sidebar" class="btn-close"><i class="fas fa-times"></i></button>
    </div>

    <ul class="nav-links">
        <li>
            <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <i class="fas fa-th-large"></i> <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="project_form.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'project_form.php' ? 'active' : ''; ?>">
                <i class="fas fa-folder-plus"></i> <span>New Project</span>
            </a>
        </li>
        <li>
            <a href="blog_posts.php" class="<?php echo strpos(basename($_SERVER['PHP_SELF']), 'blog') !== false ? 'active' : ''; ?>">
                <i class="fas fa-pen-nib"></i> <span>Blog Posts</span>
            </a>
        </li>
        <li>
            <a href="experience.php" class="<?php echo strpos(basename($_SERVER['PHP_SELF']), 'experience') !== false ? 'active' : ''; ?>">
                <i class="fas fa-briefcase"></i> <span>Experience</span>
            </a>
        </li>
        <li>
            <a href="settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i> <span>Settings</span>
            </a>
        </li>
        <li>
            <a href="../public/index.php" target="_blank">
                <i class="fas fa-external-link-alt"></i> <span>View Site</span>
            </a>
        </li>
        <li style="margin-top: auto;">
            <a href="index.php?logout=true" class="logout-link">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        </li>
    </ul>
</div>
<div class="sidebar-overlay"></div>