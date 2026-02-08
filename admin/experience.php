<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

requireLogin();

// Handle Delete
if (isset($_GET['delete'])) {
    $id = sanitize($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM experience WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: experience.php");
    exit;
}

// Fetch Items
$stmt = $pdo->query("SELECT * FROM experience ORDER BY created_at DESC");
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Experience</title>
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
                    <h1>Experience & Education</h1>
                </div>
                <div>
                    <a href="experience_form.php" class="btn btn-primary"><i class="fas fa-plus"></i> New Item</a>
                </div>
            </div>

            <div class="glass-card">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Role/Degree</th>
                                <th>Company/School</th>
                                <th>Type</th>
                                <th>Duration</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($items)): ?>
                                <tr>
                                    <td colspan="5" style="text-align:center;">No items found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['role']); ?></td>
                                        <td><?php echo htmlspecialchars($item['company']); ?></td>
                                        <td>
                                            <span class="badge <?php echo $item['type']; ?>">
                                                <?php echo ucfirst($item['type']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($item['duration']); ?></td>
                                        <td>
                                            <a href="experience_form.php?id=<?php echo $item['id']; ?>" class="btn btn-primary" style="padding:0.5rem 1rem; font-size:0.8rem;">Edit</a>
                                            <a href="?delete=<?php echo $item['id']; ?>" class="btn btn-danger" style="padding:0.5rem 1rem; font-size:0.8rem;" onclick="return confirm('Are you sure?')">Delete</a>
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
    <style>
        .badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .badge.job {
            background: rgba(0, 242, 254, 0.2);
            color: var(--primary-color);
        }

        .badge.education {
            background: rgba(255, 0, 204, 0.2);
            color: #ff00cc;
        }
    </style>
</body>

</html>