<?php
require_once "../config/db.php";
// Secure session cookie params
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();


if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $icon = $_POST['icon'] ?? '';
    $link = $_POST['link'] ?? '';
    $imageName = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageTmp = $_FILES['image']['tmp_name'];
        $imageOrig = basename($_FILES['image']['name']);
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 2 * 1024 * 1024; // 2MB
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $imageTmp);
        finfo_close($finfo);
        if (in_array($mimeType, $allowedTypes) && $_FILES['image']['size'] <= $maxSize) {
            $ext = pathinfo($imageOrig, PATHINFO_EXTENSION);
            $uniqueName = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $targetDir = '../images/';
            $targetFile = $targetDir . $uniqueName;
            if (move_uploaded_file($imageTmp, $targetFile)) {
                $imageName = $uniqueName;
            }
        }
    }
    $stmt = $conn->prepare(
        "INSERT INTO projects (title, description, icon, link, image) VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssss", $title, $description, $icon, $link, $imageName);
    $stmt->execute();
    header("Location: dashboard.php");
    exit();
}

