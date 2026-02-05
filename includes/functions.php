<?php
// includes/functions.php

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: ../admin/login.php");
        exit;
    }
}


function uploadImage($file) {
    return uploadFile($file, ['jpg', 'jpeg', 'png', 'gif']);
}

function uploadFile($file, $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf']) {
    $target_dir = "../public/uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $target_file = $target_dir . basename($file["name"]);
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Check file size (max 10MB)
    if ($file["size"] > 10000000) {
        return ["error" => "Sorry, your file is too large."];
    }

    // Allow certain file formats
    if(!in_array($fileType, $allowed_extensions)) {
        return ["error" => "Sorry, only " . implode(', ', $allowed_extensions) . " files are allowed."];
    }
    
    // Generate unique name to avoid overwrite
    $new_filename = uniqid() . '.' . $fileType;
    $target_path = $target_dir . $new_filename;

    if (move_uploaded_file($file["tmp_name"], $target_path)) {
        return ["success" => "uploads/" . $new_filename]; // Return relative path for DB
    } else {
        return ["error" => "Sorry, there was an error uploading your file."];
    }
}


function getSettings($pdo) {
    return $pdo->query("SELECT setting_key, setting_value FROM site_settings")->fetchAll(PDO::FETCH_KEY_PAIR);
}
?>
