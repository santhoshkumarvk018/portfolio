<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

requireLogin();

$item = [
    'id' => '',
    'role' => '',
    'company' => '',
    'duration' => '',
    'description' => '',
    'type' => 'job'
];

$error = '';
$is_edit = false;

if (isset($_GET['id'])) {
    $is_edit = true;
    $stmt = $pdo->prepare("SELECT * FROM experience WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $fetched = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($fetched) $item = $fetched;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = sanitize($_POST['role']);
    $company = sanitize($_POST['company']);
    $duration = sanitize($_POST['duration']);
    $description = sanitize($_POST['description']);
    $type = sanitize($_POST['type']);

    if ($is_edit) {
        $stmt = $pdo->prepare("UPDATE experience SET role=?, company=?, duration=?, description=?, type=? WHERE id=?");
        $stmt->execute([$role, $company, $duration, $description, $type, $item['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO experience (role, company, duration, description, type) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$role, $company, $duration, $description, $type]);
    }
    header("Location: experience.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo $is_edit ? 'Edit' : 'New'; ?> Experience</title>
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

            <div class="glass-card" style="max-width: 800px; margin: 0 auto;">
                <h2 style="color:var(--primary-color); margin-bottom:1.5rem; text-align:center;">
                    <?php echo $is_edit ? 'Edit Item' : 'Add Experience/Education'; ?>
                </h2>

                <form method="POST">
                    <div class="form-group">
                        <label>Type</label>
                        <select name="type" style="width:100%; padding:10px; background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.2); color:white; border-radius:5px;">
                            <option value="job" <?php echo $item['type'] == 'job' ? 'selected' : ''; ?>>Job / Internship</option>
                            <option value="education" <?php echo $item['type'] == 'education' ? 'selected' : ''; ?>>Education</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Role / Degree</label>
                        <input type="text" name="role" value="<?php echo htmlspecialchars($item['role']); ?>" required placeholder="e.g. Frontend Dev or MCA">
                    </div>

                    <div class="form-group">
                        <label>Company / University</label>
                        <input type="text" name="company" value="<?php echo htmlspecialchars($item['company']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Duration</label>
                        <input type="text" name="duration" value="<?php echo htmlspecialchars($item['duration']); ?>" placeholder="e.g. Jan 2024 - Present">
                    </div>

                    <div class="form-group">
                        <label>Description (Optional)</label>
                        <textarea name="description" rows="4"><?php echo htmlspecialchars($item['description']); ?></textarea>
                    </div>

                    <div style="margin-top: 2rem; display:flex; gap:1rem;">
                        <button type="submit" class="btn btn-primary" style="flex:1;">Save</button>
                        <a href="experience.php" class="btn btn-logout" style="flex:1; text-align:center; border:1px solid rgba(255,255,255,0.2);">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="js/admin.js"></script>
</body>

</html>