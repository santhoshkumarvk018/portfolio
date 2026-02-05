<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

requireLogin();

$msg = '';

// Handle Save
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle Text Inputs
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'setting_') === 0) {
            $setting_key = substr($key, 8); // Remove 'setting_' prefix
            $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$setting_key, $value, $value]);
        }
    }

    // Handle File Uploads
    $file_fields = ['hero_image', 'profile_image', 'resume_url'];
    foreach ($file_fields as $field) {
        $input_name = 'setting_' . $field;
        if (isset($_FILES[$input_name]) && $_FILES[$input_name]['error'] === UPLOAD_ERR_OK) {
            // Determine allowed extensions based on field
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            if ($field === 'resume_url') {
                $allowed = ['pdf', 'doc', 'docx'];
            }

            $uploadResult = uploadFile($_FILES[$input_name], $allowed);
            if (isset($uploadResult['success'])) {
                $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
                $stmt->execute([$field, $uploadResult['success'], $uploadResult['success']]);
            } else {
                $msg .= " Error uploading $field: " . $uploadResult['error'];
            }
        }
    }

    if (empty($msg)) {
        $msg = "Settings updated successfully!";
    }
}

// Fetch current settings
$settings_raw = $pdo->query("SELECT setting_key, setting_value FROM site_settings")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Site Settings</title>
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
                    <h1 style="font-size:2rem; margin:0;">Settings</h1>
                </div>
            </div>

            <div class="glass-card" style="max-width: 800px; margin: 0 auto;">
                <h2 style="color:var(--primary-color); text-align:center; margin-bottom:1.5rem;">
                    <i class="fas fa-cog"></i> Site Settings
                </h2>

                <?php if ($msg): ?>
                    <p style="color:var(--success); text-align:center; margin-bottom:1rem; font-weight:bold;"><?php echo $msg; ?></p>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Hero Title (Your Name)</label>
                        <input type="text" name="setting_hero_title" value="<?php echo htmlspecialchars($settings_raw['hero_title'] ?? ''); ?>">
                    </div>

                    <div class="form-group" style="display:flex; gap:1rem;">
                        <div style="flex:1;">
                            <label>Profile Picture</label>
                            <?php if (!empty($settings_raw['profile_image'])): ?>
                                <div style="margin-bottom:0.5rem;"><img src="../public/<?php echo htmlspecialchars($settings_raw['profile_image']); ?>" style="height:50px; border-radius:50%;"></div>
                            <?php endif; ?>
                            <input type="file" name="setting_profile_image">
                        </div>
                        <div style="flex:1;">
                            <label>Hero Background Image (Optional)</label>
                            <?php if (!empty($settings_raw['hero_image'])): ?>
                                <div style="margin-bottom:0.5rem;"><img src="../public/<?php echo htmlspecialchars($settings_raw['hero_image']); ?>" style="height:50px;"></div>
                            <?php endif; ?>
                            <input type="file" name="setting_hero_image">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Website Theme</label>
                        <div class="theme-grid">

                            <!-- Default -->
                            <label class="theme-option">
                                <input type="radio" name="setting_theme" value="default" <?php echo ($settings_raw['theme'] ?? 'default') == 'default' ? 'checked' : ''; ?>>
                                <div class="theme-card">
                                    <div class="color-preview">
                                        <span class="color-dot" style="background:#050510;"></span>
                                        <span class="color-dot" style="background:#00f2fe;"></span>
                                    </div>
                                    <span class="theme-name">Cyberpunk</span>
                                </div>
                            </label>

                            <!-- Minimal -->
                            <label class="theme-option">
                                <input type="radio" name="setting_theme" value="minimal" <?php echo ($settings_raw['theme'] ?? '') == 'minimal' ? 'checked' : ''; ?>>
                                <div class="theme-card">
                                    <div class="color-preview">
                                        <span class="color-dot" style="background:#f4f4f4;"></span>
                                        <span class="color-dot" style="background:#333;"></span>
                                    </div>
                                    <span class="theme-name">Minimal</span>
                                </div>
                            </label>

                            <!-- Professional -->
                            <label class="theme-option">
                                <input type="radio" name="setting_theme" value="professional" <?php echo ($settings_raw['theme'] ?? '') == 'professional' ? 'checked' : ''; ?>>
                                <div class="theme-card">
                                    <div class="color-preview">
                                        <span class="color-dot" style="background:#0f172a;"></span>
                                        <span class="color-dot" style="background:#d4af37;"></span>
                                    </div>
                                    <span class="theme-name">Professional</span>
                                </div>
                            </label>

                            <!-- Retro -->
                            <label class="theme-option">
                                <input type="radio" name="setting_theme" value="retro" <?php echo ($settings_raw['theme'] ?? '') == 'retro' ? 'checked' : ''; ?>>
                                <div class="theme-card">
                                    <div class="color-preview">
                                        <span class="color-dot" style="background:#0a0a0a;"></span>
                                        <span class="color-dot" style="background:#33ff00;"></span>
                                    </div>
                                    <span class="theme-name">Retro</span>
                                </div>
                            </label>

                        </div>
                    </div>

                    <div class="form-group">
                        <label>Hero Subtitle</label>
                        <textarea name="setting_hero_subtitle" rows="3"><?php echo htmlspecialchars($settings_raw['hero_subtitle'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>About Me Text</label>
                        <textarea name="setting_about_text" rows="6"><?php echo htmlspecialchars($settings_raw['about_text'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Skills List (Comma separated)</label>
                        <textarea name="setting_skills_list" rows="3"><?php echo htmlspecialchars($settings_raw['skills_list'] ?? 'PHP, JavaScript, SQL, HTML, CSS'); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Skills Template</label>
                        <select name="setting_skills_template" class="form-control" style="padding: 10px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; width: 100%;">
                            <option value="tags" <?php echo ($settings_raw['skills_template'] ?? 'tags') == 'tags' ? 'selected' : ''; ?>>Tags (Default)</option>
                            <option value="cards" <?php echo ($settings_raw['skills_template'] ?? '') == 'cards' ? 'selected' : ''; ?>>Grid Cards</option>
                            <option value="minimal" <?php echo ($settings_raw['skills_template'] ?? '') == 'minimal' ? 'selected' : ''; ?>>Minimal List</option>
                            <option value="neon" <?php echo ($settings_raw['skills_template'] ?? '') == 'neon' ? 'selected' : ''; ?>>Neon Glow</option>
                            <option value="orb" <?php echo ($settings_raw['skills_template'] ?? '') == 'orb' ? 'selected' : ''; ?>>3D Orbs</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Resume (PDF/DOC)</label>
                        <?php if (!empty($settings_raw['resume_url'])): ?>
                            <div style="margin-bottom:0.5rem;"><a href="../public/<?php echo htmlspecialchars($settings_raw['resume_url']); ?>" target="_blank" style="color:var(--primary-color);">View Current Resume</a></div>
                        <?php endif; ?>
                        <input type="file" name="setting_resume_url">
                    </div>

                    <div style="margin-top: 2rem; display:flex; gap:1rem;">
                        <button type="submit" class="btn btn-primary" style="flex:1;">Save Changes</button>
                        <a href="index.php" class="btn btn-logout" style="flex:1; text-align:center; border:1px solid rgba(255,255,255,0.2);">Back to Dashboard</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="js/admin.js"></script>
</body>

</html>