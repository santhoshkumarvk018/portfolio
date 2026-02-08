<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

requireLogin();

$post = [
    'id' => '',
    'title' => '',
    'slug' => '',
    'content' => '',
    'excerpt' => '',
    'image_url' => '',
    'published_at' => null
];

$error = '';
$is_edit = false;

// If editing, fetch existing data
if (isset($_GET['id'])) {
    $is_edit = true;
    $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $fetched_post = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($fetched_post) {
        $post = $fetched_post;
    } else {
        header("Location: blog_posts.php");
        exit;
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    // Generate slug if empty or sanitize provided one
    $slug = sanitize($_POST['slug']);
    if (empty($slug)) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    }

    $content = $_POST['content']; // Don't fully sanitize HTML if using a rich text editor, but for now we keep it simple or allow basic tags
    // For security in a real app, use HTMLPurifier. Here we'll just trim.
    $content = trim($content);

    $excerpt = sanitize($_POST['excerpt']);

    $is_published = isset($_POST['is_published']) ? 1 : 0;
    $published_at = $is_published ? ($post['published_at'] ?? date('Y-m-d H:i:s')) : null;

    $image_path = $post['image_url'];

    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_result = uploadImage($_FILES['image']);
        if (isset($upload_result['success'])) {
            $image_path = $upload_result['success'];
        } else {
            $error = $upload_result['error'];
        }
    }

    if (!$error) {
        if ($is_edit) {
            $stmt = $pdo->prepare("UPDATE blog_posts SET title = ?, slug = ?, content = ?, excerpt = ?, image_url = ?, published_at = ? WHERE id = ?");
            $stmt->execute([$title, $slug, $content, $excerpt, $image_path, $published_at, $post['id']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO blog_posts (title, slug, content, excerpt, image_url, published_at) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $slug, $content, $excerpt, $image_path, $published_at]);
        }
        header("Location: blog_posts.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo $is_edit ? 'Edit' : 'New'; ?> Post</title>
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
                </div>
            </div>

            <div class="glass-card" style="max-width: 900px; margin: 0 auto;">
                <h2 style="color:var(--primary-color); margin-bottom:1.5rem; text-align:center;">
                    <?php echo $is_edit ? 'Edit Post' : 'New Post'; ?>
                </h2>

                <?php if ($error): ?>
                    <p style="color:var(--danger); text-align:center; margin-bottom:1rem;"><?php echo $error; ?></p>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Slug (URL friendly version, leave empty to auto-generate)</label>
                        <input type="text" name="slug" value="<?php echo htmlspecialchars($post['slug']); ?>">
                    </div>

                    <div class="form-group">
                        <label>Excerpt (Short summary)</label>
                        <textarea name="excerpt" rows="3"><?php echo htmlspecialchars($post['excerpt']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Content</label>
                        <textarea name="content" rows="15" style="font-family:monospace;"><?php echo htmlspecialchars($post['content']); ?></textarea>
                        <small style="color:var(--light-text);">HTML is allowed.</small>
                    </div>

                    <div class="form-group">
                        <label>Featured Image</label>
                        <?php if ($post['image_url']): ?>
                            <div style="margin-bottom:0.5rem;">
                                <img src="../public/<?php echo $post['image_url']; ?>" style="height:100px; border-radius:8px;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image">
                    </div>

                    <div class="form-group" style="display:flex; align-items:center; gap:10px;">
                        <input type="checkbox" name="is_published" id="is_published" <?php echo $post['published_at'] ? 'checked' : ''; ?> style="width:auto;">
                        <label for="is_published" style="margin-bottom:0; cursor:pointer;">Publish Immediately?</label>
                    </div>

                    <div style="margin-top: 2rem; display:flex; gap:1rem;">
                        <button type="submit" class="btn btn-primary" style="flex:1;">Save Post</button>
                        <a href="blog_posts.php" class="btn btn-logout" style="flex:1; text-align:center; border:1px solid rgba(255,255,255,0.2);">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="js/admin.js"></script>
</body>

</html>