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
    <div class="dashboard-container">
        <div class="header">
            <div>
                <h1 style="font-size:1.5rem;">Dashboard</h1>
                <p style="color:var(--light-text); font-size:0.9rem;">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
            </div>
            <div style="display:flex; align-items:center;">
                <div class="theme-switch-wrapper">
                    <span style="font-size:0.8rem; margin-right:8px; color:var(--light-text);"><i class="fas fa-sun"></i></span>
                    <label class="theme-switch" for="theme-toggle">
                        <input type="checkbox" id="theme-toggle">
                        <span class="slider round"></span>
                    </label>
                    <span style="font-size:0.8rem; margin-left:8px; color:var(--light-text);"><i class="fas fa-moon"></i></span>
                </div>
                <a href="settings.php" class="btn btn-primary" style="margin-right: 10px;"><i class="fas fa-cog"></i> Settings</a>
                <a href="blog_posts.php" class="btn btn-primary" style="margin-right: 10px; background: linear-gradient(45deg, #ff00cc, #333399);"><i class="fas fa-pen-nib"></i> Blog</a>
                <a href="?logout=true" class="btn btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="glass-card" style="margin-bottom: 2rem;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                <h2 style="color:var(--primary-color);">Projects</h2>
                <a href="project_form.php" class="btn btn-primary"><i class="fas fa-plus"></i> New Project</a>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($projects as $p): ?>
                            <tr>
                                <td>
                                    <?php if ($p['image_url']): ?>
                                        <img src="../public/<?php echo htmlspecialchars($p['image_url']); ?>" class="thumb" alt="img">
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($p['title']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($p['created_at'])); ?></td>
                                <td>
                                    <a href="project_form.php?id=<?php echo $p['id']; ?>" class="btn btn-primary" style="padding:0.5rem 1rem; font-size:0.8rem;">Edit</a>
                                    <a href="?delete_project=<?php echo $p['id']; ?>" class="btn btn-danger" style="padding:0.5rem 1rem; font-size:0.8rem;" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="glass-card">
            <h2 style="color:var(--primary-color); margin-bottom:1rem;">Messages</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>From</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $m): ?>
                            <tr>
                                <td style="min-width:150px;">
                                    <strong><?php echo htmlspecialchars($m['name']); ?></strong><br>
                                    <span style="font-size:0.8rem; color:var(--light-text);"><?php echo htmlspecialchars($m['email']); ?></span>
                                </td>
                                <td><?php echo nl2br(htmlspecialchars($m['message'])); ?></td>
                                <td style="white-space:nowrap;"><?php echo date('M d, Y', strtotime($m['sent_at'])); ?></td>
                                <td>
                                    <a href="?delete_msg=<?php echo $m['id']; ?>" class="btn btn-danger" style="padding:0.4rem 0.8rem; font-size:0.8rem;" onclick="return confirm('Delete message?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="js/admin.js"></script>
</body>

</html>