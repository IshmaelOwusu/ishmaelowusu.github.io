<?php
require_once "../config/db.php";
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
$result = $conn->query("SELECT * FROM activity_log ORDER BY timestamp DESC LIMIT 100");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity Log</title>
    <link rel="stylesheet" href="../style.css" />
</head>
<body>
    <main class="hero">
        <h1>Activity Log</h1>
        <table style="width:100%;max-width:800px;margin:auto;border-collapse:collapse;color:#000;">
            <thead>
                <tr><th>Admin</th><th>Action</th><th>Timestamp</th></tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) {
                    echo "<tr><td>" . htmlspecialchars($row['admin']) . "</td><td>" . htmlspecialchars($row['action']) . "</td><td>" . $row['timestamp'] . "</td></tr>";
                } ?>
            </tbody>
        </table>
    </main>
</body>
</html>
