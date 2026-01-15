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

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    // Delete project image if exists
    $result = $conn->query("SELECT image FROM projects WHERE id = $id");
    if ($result && $row = $result->fetch_assoc()) {
        if (!empty($row['image'])) {
            $imagePath = '../images/' . $row['image'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
    }
    // Delete project from database
    $stmt = $conn->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header("Location: dashboard.php");
exit();
