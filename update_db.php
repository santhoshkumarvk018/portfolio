<?php
// update_db.php
require_once 'config/db.php';

echo "Updating database schema...<br>";

// 1. Ensure site_settings table exists (already in schema but good to check)
$pdo->exec("CREATE TABLE IF NOT EXISTS site_settings (
    setting_key VARCHAR(50) PRIMARY KEY,
    setting_value TEXT
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content TEXT NOT NULL,
    excerpt TEXT,
    image_url VARCHAR(255),
    published_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS experience (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role VARCHAR(100) NOT NULL,
    company VARCHAR(100) NOT NULL,
    duration VARCHAR(50) NOT NULL,
    description TEXT,
    type ENUM('job', 'education') DEFAULT 'job',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// 2. Define default settings
$default_settings = [
    'hero_title' => 'My Portfolio',
    'hero_subtitle' => 'Web Developer & Designer',
    'hero_image' => '', /* path to image */
    'profile_image' => '', /* path to image */
    'about_text' => 'I am a passionate developer...',
    'skills_list' => 'HTML, CSS, JavaScript, PHP, MySQL, MCA Student, React & Django Dev, AI Enthusiast',
    'resume_url' => '',
    'theme' => 'default'
];

foreach ($default_settings as $key => $val) {
    // Check if key exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM site_settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    if ($stmt->fetchColumn() == 0) {
        $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?)");
        $stmt->execute([$key, $val]);
        echo "Added setting: $key<br>";
    } else {
        echo "Setting exists: $key<br>";
    }
}

echo "Database update completed.";
