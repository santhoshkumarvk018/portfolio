<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

requireLogin();

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Handle Message Deletion
if (isset($_GET['delete_msg'])) {
    $id = sanitize($_GET['delete_msg']);
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php");
    exit;
}

// Handle Project Deletion
if (isset($_GET['delete_project'])) {
    $id = sanitize($_GET['delete_project']);
    // Optional: Delete image file as well
    $stmt = $pdo->prepare("SELECT image_url FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    $project = $stmt->fetch();
    if ($project && $project['image_url']) {
        $file_path = "../public/" . $project['image_url'];
        if (file_exists($file_path)) unlink($file_path);
    }

    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php");
    exit;
}

// Fetch Data
$projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
$messages = $pdo->query("SELECT * FROM messages ORDER BY sent_at DESC")->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        (function() {
            const savedTheme = localStorage.getItem('user-theme');
            if (savedTheme) {
                document.documentElement.setAttribute('data-theme', savedTheme);
            }
        })();
    </script>
</head>

<body>
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <div class="dashboard-container">
            <!-- Header Section -->
            <div class="header">
                <div style="display:flex; align-items:center;">
                    <button class="hamburger" id="sidebar-toggle"><i class="fas fa-bars"></i></button>
                    <div>
                        <h1 style="font-size:2rem; margin-bottom:0.3rem;">Dashboard</h1>
                        <p style="color:var(--light-text); font-size:0.95rem;">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
                    </div>
                </div>
                <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                    <div class="theme-switch-wrapper">
                        <span style="font-size:0.8rem; margin-right:8px; color:var(--light-text);"><i class="fas fa-sun"></i></span>
                        <label class="theme-switch" for="theme-toggle">
                            <input type="checkbox" id="theme-toggle">
                            <span class="slider round"></span>
                        </label>
                        <span style="font-size:0.8rem; margin-left:8px; color:var(--light-text);"><i class="fas fa-moon"></i></span>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="glass-card stat-card">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <p style="color:var(--light-text); font-size:0.9rem; margin-bottom:0.5rem;">Total Projects</p>
                            <h2 style="font-size:2.5rem; color:var(--primary-color); margin:0;"><?php echo count($projects); ?></h2>
                        </div>
                        <div class="stat-icon" style="background:linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
                            <i class="fas fa-folder-open"></i>
                        </div>
                    </div>
                </div>

                <div class="glass-card stat-card">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <p style="color:var(--light-text); font-size:0.9rem; margin-bottom:0.5rem;">New Messages</p>
                            <h2 style="font-size:2.5rem; color:#ff00cc; margin:0;"><?php echo count($messages); ?></h2>
                        </div>
                        <div class="stat-icon" style="background:linear-gradient(135deg, #ff00cc, #333399);">
                            <i class="fas fa-envelope"></i>
                        </div>
                    </div>
                </div>

                <div class="glass-card stat-card">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <p style="color:var(--light-text); font-size:0.9rem; margin-bottom:0.5rem;">Blog Posts</p>
                            <h2 style="font-size:2.5rem; color:#4facfe; margin:0;">
                                <?php
                                $blog_count = $pdo->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn();
                                echo $blog_count;
                                ?>
                            </h2>
                        </div>
                        <div class="stat-icon" style="background:linear-gradient(135deg, #00f2fe, #4facfe);">
                            <i class="fas fa-blog"></i>
                        </div>
                    </div>
                </div>

                <div class="glass-card stat-card">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <p style="color:var(--light-text); font-size:0.9rem; margin-bottom:0.5rem;">Experience Items</p>
                            <h2 style="font-size:2.5rem; color:#ffa500; margin:0;">
                                <?php
                                $exp_count = $pdo->query("SELECT COUNT(*) FROM experience")->fetchColumn();
                                echo $exp_count;
                                ?>
                            </h2>
                        </div>
                        <div class="stat-icon" style="background:linear-gradient(135deg, #ffa500, #ff6347);">
                            <i class="fas fa-briefcase"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Projects Section -->
            <div class="glass-card" style="margin-bottom: 2rem;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
                    <h2 style="color:var(--primary-color); margin:0; font-size:1.5rem;"><i class="fas fa-folder-open" style="margin-right:10px;"></i>Projects</h2>
                    <a href="project_form.php" class="btn btn-primary"><i class="fas fa-plus"></i> New Project</a>
                </div>

                <?php if (empty($projects)): ?>
                    <div style="text-align:center; padding:3rem; color:var(--light-text);">
                        <i class="fas fa-folder-open" style="font-size:4rem; opacity:0.3; margin-bottom:1rem;"></i>
                        <p style="font-size:1.1rem;">No projects yet. Create your first project!</p>
                    </div>
                <?php else: ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th style="width:80px;">Image</th>
                                    <th>Title</th>
                                    <th style="width:150px;">Created</th>
                                    <th style="width:200px; text-align:center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($projects as $p): ?>
                                    <tr>
                                        <td>
                                            <?php if ($p['image_url']): ?>
                                                <img src="../public/<?php echo htmlspecialchars($p['image_url']); ?>" class="thumb" alt="img" style="width:50px; height:50px; object-fit:cover; border-radius:8px;">
                                            <?php else: ?>
                                                <div style="width:50px; height:50px; background:rgba(255,255,255,0.1); border-radius:8px; display:flex; align-items:center; justify-content:center;">
                                                    <i class="fas fa-image" style="color:var(--light-text);"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><strong><?php echo htmlspecialchars($p['title']); ?></strong></td>
                                        <td style="color:var(--light-text);"><?php echo date('M d, Y', strtotime($p['created_at'])); ?></td>
                                        <td style="text-align:center;">
                                            <a href="project_form.php?id=<?php echo $p['id']; ?>" class="btn btn-primary" style="padding:0.5rem 1rem; font-size:0.85rem; margin-right:0.5rem;">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="?delete_project=<?php echo $p['id']; ?>" class="btn btn-danger" style="padding:0.5rem 1rem; font-size:0.85rem;" onclick="return confirm('Are you sure you want to delete this project?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Messages Section -->
            <div class="glass-card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
                    <h2 style="color:var(--primary-color); margin:0; font-size:1.5rem;"><i class="fas fa-envelope" style="margin-right:10px;"></i>Messages</h2>
                    <?php if (!empty($messages)): ?>
                        <span style="background:linear-gradient(135deg, #ff00cc, #333399); padding:0.4rem 1rem; border-radius:20px; font-size:0.85rem; font-weight:600;">
                            <?php echo count($messages); ?> New
                        </span>
                    <?php endif; ?>
                </div>

                <?php if (empty($messages)): ?>
                    <div style="text-align:center; padding:3rem; color:var(--light-text);">
                        <i class="fas fa-envelope-open" style="font-size:4rem; opacity:0.3; margin-bottom:1rem;"></i>
                        <p style="font-size:1.1rem;">No messages yet. Check back later!</p>
                    </div>
                <?php else: ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th style="width:200px;">From</th>
                                    <th>Message</th>
                                    <th style="width:150px;">Date</th>
                                    <th style="width:100px; text-align:center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($messages as $m): ?>
                                    <tr>
                                        <td>
                                            <strong style="color:var(--primary-color);"><?php echo htmlspecialchars($m['name']); ?></strong><br>
                                            <span style="font-size:0.8rem; color:var(--light-text);">
                                                <i class="fas fa-envelope" style="margin-right:5px;"></i><?php echo htmlspecialchars($m['email']); ?>
                                            </span>
                                        </td>
                                        <td style="max-width:400px; overflow:hidden; text-overflow:ellipsis;">
                                            <?php echo nl2br(htmlspecialchars(substr($m['message'], 0, 150))); ?>
                                            <?php if (strlen($m['message']) > 150) echo '...'; ?>
                                        </td>
                                        <td style="color:var(--light-text);">
                                            <i class="fas fa-clock" style="margin-right:5px;"></i>
                                            <?php echo date('M d, Y', strtotime($m['sent_at'])); ?>
                                        </td>
                                        <td style="text-align:center;">
                                            <a href="?delete_msg=<?php echo $m['id']; ?>" class="btn btn-danger" style="padding:0.5rem 0.8rem; font-size:0.85rem;" onclick="return confirm('Delete this message?')" title="Delete Message">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="js/admin.js"></script>
</body>

</html>