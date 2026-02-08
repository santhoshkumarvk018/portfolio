<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Portfolio</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <!-- Theme Loader Removed: Locked to Neon Dark -->

</head>

<body>

    <div class="admin-wrapper">
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <span class="logo-text">Admin Panel</span>
                <button class="toggle-btn" id="sidebarToggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <ul class="nav-links">
                <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
                <li><a href="project_form.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'project_form.php' ? 'active' : ''; ?>"><i class="fas fa-briefcase"></i> <span>Add Project</span></a></li>
                <li><a href="blog_posts.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'blog_posts.php' ? 'active' : ''; ?>"><i class="fas fa-file-alt"></i> <span>Blog Posts</span></a></li>
                <li><a href="experience.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'experience.php' ? 'active' : ''; ?>"><i class="fas fa-history"></i> <span>Experience</span></a></li>
                <li><a href="settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>"><i class="fas fa-cog"></i> <span>Settings</span></a></li>
                <li style="margin-top: auto;"><a href="logout.php" style="color: var(--danger-color, #ff4d4d);"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            </ul>
        </nav>

        <!-- Main Content Wrapper -->
        <div class="main-content" id="mainContent">
            <!-- Topbar -->
            <header class="topbar">
                <h2 style="font-size: 1.2rem; margin:0;"><?php echo str_replace('.php', '', ucfirst(basename($_SERVER['PHP_SELF']))); ?></h2>
                <div class="user-menu">
                    <span>Welcome, Admin</span>
                    <div class="admin-avatar">A</div>
                </div>
            </header>

            <!-- Page Content Starts Here -->
            <div class="dashboard-container">

                <script>
                    function toggleSidebar() {
                        document.getElementById('sidebar').classList.toggle('collapsed');
                        document.getElementById('mainContent').classList.toggle('expanded');
                    }
                </script>