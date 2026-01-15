<?php
require_once "../config/db.php";
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
$result = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Users</title>
    <link rel="stylesheet" href="../style.css" />
</head>
<body>
    <main class="hero">
        <h1>Admin Users</h1>
        <table style="width:100%;max-width:800px;margin:auto;border-collapse:collapse;color:#000;">
            <thead>
                <tr><th>ID</th><th>Username</th><th>Role</th></tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) {
                    echo "<tr><td>" . $row['id'] . "</td><td>" . htmlspecialchars($row['username']) . "</td><td>" . htmlspecialchars($row['role']) . "</td></tr>";
                } ?>
            </tbody>
        </table>
    </main>
</body>
</html>
