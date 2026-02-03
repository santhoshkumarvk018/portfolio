<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

requireLogin();

$msg = '';

// Handle Save
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'setting_') === 0) {
            $real_key = substr($key, 8); // remove 'setting_' prefix
            $safe_value = trim($value); 
            
            $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$real_key, $safe_value, $safe_value]);
        }
    }
    $msg = "Settings updated successfully!";
}

// Fetch current settings
$settings_raw = $pdo->query("SELECT * FROM site_settings")->fetchAll(PDO::FETCH_KEY_PAIR);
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
    <div class="dashboard-container">
        <div class="glass-card" style="max-width: 600px; margin: 0 auto;">
            <h2 style="color:var(--primary-color); text-align:center; margin-bottom:1.5rem;">
                <i class="fas fa-cog"></i> Site Settings
            </h2>
            
            <?php if ($msg): ?>
                <p style="color:var(--success); text-align:center; margin-bottom:1rem; font-weight:bold;"><?php echo $msg; ?></p>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Hero Title (Your Name)</label>
                    <input type="text" name="setting_hero_title" value="<?php echo htmlspecialchars($settings_raw['hero_title'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label>Hero Subtitle</label>
                    <textarea name="setting_hero_subtitle" rows="3"><?php echo htmlspecialchars($settings_raw['hero_subtitle'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>About Me Text</label>
                    <textarea name="setting_about_text" rows="6"><?php echo htmlspecialchars($settings_raw['about_text'] ?? ''); ?></textarea>
                </div>

                <div style="margin-top: 2rem; display:flex; gap:1rem;">
                    <button type="submit" class="btn btn-primary" style="flex:1;">Save Changes</button>
                    <a href="index.php" class="btn btn-logout" style="flex:1; text-align:center; border:1px solid rgba(255,255,255,0.2);">Back to Dashboard</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
