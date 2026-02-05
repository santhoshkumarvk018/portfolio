<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

requireLogin();

$project = [
    'id' => '',
    'title' => '',
    'description' => '',
    'image_url' => '',
    'project_url' => '',
    'repo_url' => ''
];

$error = '';
$is_edit = false;

// If editing, fetch existing data
if (isset($_GET['id'])) {
    $is_edit = true;
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $fetched_project = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($fetched_project) {
        $project = $fetched_project;
    } else {
        header("Location: index.php");
        exit;
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $project_url = sanitize($_POST['project_url']);
    $repo_url = sanitize($_POST['repo_url']);

    $image_path = $project['image_url']; // Keep old image by default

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
            $stmt = $pdo->prepare("UPDATE projects SET title = ?, description = ?, image_url = ?, project_url = ?, repo_url = ? WHERE id = ?");
            $stmt->execute([$title, $description, $image_path, $project_url, $repo_url, $project['id']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO projects (title, description, image_url, project_url, repo_url) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title, $description, $image_path, $project_url, $repo_url]);
        }
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo $is_edit ? 'Edit' : 'Add'; ?> Project</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

            <div class="glass-card" style="max-width: 800px; margin: 0 auto;">
                <h2 style="color:var(--primary-color); margin-bottom:1.5rem; text-align:center;">
                    <?php echo $is_edit ? 'Edit Project' : 'Add New Project'; ?>
                </h2>

                <?php if ($error): ?>
                    <p style="color:var(--danger); text-align:center; margin-bottom:1rem;"><?php echo $error; ?></p>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" value="<?php echo htmlspecialchars($project['title']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="5"><?php echo htmlspecialchars($project['description']); ?></textarea>
                    </div>

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label>Live URL</label>
                            <input type="text" name="project_url" value="<?php echo htmlspecialchars($project['project_url']); ?>">
                        </div>
                        <div class="form-group">
                            <label>GitHub URL</label>
                            <input type="text" name="repo_url" value="<?php echo htmlspecialchars($project['repo_url']); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Project Image</label>
                        <?php if ($project['image_url']): ?>
                            <div style="margin-bottom:0.5rem;">
                                <img src="../public/<?php echo $project['image_url']; ?>" style="height:100px; border-radius:8px;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image">
                    </div>

                    <div style="margin-top: 2rem; display:flex; gap:1rem;">
                        <button type="submit" class="btn btn-primary" style="flex:1;">Save Project</button>
                        <a href="index.php" class="btn btn-logout" style="flex:1; text-align:center; border:1px solid rgba(255,255,255,0.2);">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="js/admin.js"></script>
</body>

</html>