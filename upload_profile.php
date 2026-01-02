<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

if (!isset($_FILES['profile_pic'])) {
    echo json_encode(['success' => false, 'message' => 'No file uploaded']);
    exit;
}

$target_dir = "uploads/profiles/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$file = $_FILES['profile_pic'];
$file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$new_filename = uniqid() . '.' . $file_extension;
$target_file = $target_dir . $new_filename;

if (move_uploaded_file($file['tmp_name'], $target_file)) {
    $stmt = $conn->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
    $stmt->bind_param("si", $new_filename, $_SESSION['user_id']);
    $stmt->execute();
    
    echo json_encode([
        'success' => true,
        'image_url' => $target_file
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to upload file'
    ]);
}
