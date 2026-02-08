<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

requireLogin();

// Handle Delete
if (isset($_GET['delete'])) {
    $id = sanitize($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM blog_posts WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: blog_posts.php");
    exit;
}

// Fetch Posts
$stmt = $pdo->query("SELECT * FROM blog_posts ORDER BY created_at DESC");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Blog Posts</title>
    <link id="theme-stylesheet" rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="../public/js/theme-loader.js"></script>
</head>

<body>
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <div class="dashboard-container">
            <div class="header">
                <div style="display:flex; align-items:center;">
                    <button class="hamburger" id="sidebar-toggle"><i class="fas fa-bars"></i></button>
                    <h1>Blog Posts</h1>
                </div>
                <div>
                    <a href="blog_form.php" class="btn btn-primary"><i class="fas fa-plus"></i> New Post</a>
                </div>
            </div>

            <div class="glass-card">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($posts)): ?>
                                <tr>
                                    <td colspan="4" style="text-align:center;">No posts found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($posts as $post): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($post['title']); ?></td>
                                        <td>
                                            <?php if ($post['published_at']): ?>
                                                <span style="color:var(--success); font-weight:bold;">Published</span>
                                            <?php else: ?>
                                                <span style="color:var(--warning); font-weight:bold;">Draft</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($post['created_at'])); ?></td>
                                        <td>
                                            <a href="blog_form.php?id=<?php echo $post['id']; ?>" class="btn btn-primary" style="padding:0.5rem 1rem; font-size:0.8rem;">Edit</a>
                                            <a href="?delete=<?php echo $post['id']; ?>" class="btn btn-danger" style="padding:0.5rem 1rem; font-size:0.8rem;" onclick="return confirm('Are you sure?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="js/admin.js"></script>
</body>

</html>