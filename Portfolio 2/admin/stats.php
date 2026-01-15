<?php
require_once "../config/db.php";
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
$projectCount = $conn->query("SELECT COUNT(*) as cnt FROM projects")->fetch_assoc()['cnt'];
$userCount = $conn->query("SELECT COUNT(*) as cnt FROM users")->fetch_assoc()['cnt'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Stats</title>
    <link rel="stylesheet" href="../style.css" />
</head>
<body>
    <main class="hero">
        <h1>Dashboard Stats</h1>
        <p>Total Projects: <?php echo $projectCount; ?></p>
        <p>Total Admin Users: <?php echo $userCount; ?></p>
    </main>
</body>
</html>
