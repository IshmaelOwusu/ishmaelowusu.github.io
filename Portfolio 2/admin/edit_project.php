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

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}
$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $icon = $_POST['icon'];
    $link = $_POST['link'];
    $category = $_POST['category'];
    $stmt = $conn->prepare("UPDATE projects SET title=?, description=?, icon=?, link=?, category=? WHERE id=?");
    $stmt->bind_param("sssssi", $title, $description, $icon, $link, $category, $id);
    $stmt->execute();
    header("Location: dashboard.php");
    exit();
}

$result = $conn->query("SELECT * FROM projects WHERE id = $id");
$project = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Project</title>
    <link rel="stylesheet" href="../style.css" />
</head>
<body>
    <main class="hero">
        <h1>Edit Project</h1>
        <form method="POST" style="max-width:400px;margin:auto;">
            <input type="text" name="title" value="<?php echo htmlspecialchars($project['title']); ?>" required style="width:100%;margin-bottom:1rem;padding:0.7rem;">
            <textarea name="description" required style="width:100%;margin-bottom:1rem;padding:0.7rem;"><?php echo htmlspecialchars($project['description']); ?></textarea>
            <input type="text" name="icon" value="<?php echo htmlspecialchars($project['icon']); ?>" style="width:100%;margin-bottom:1rem;padding:0.7rem;">
            <input type="text" name="link" value="<?php echo htmlspecialchars($project['link']); ?>" style="width:100%;margin-bottom:1rem;padding:0.7rem;">
            <input type="text" name="category" value="<?php echo htmlspecialchars($project['category'] ?? ''); ?>" style="width:100%;margin-bottom:1rem;padding:0.7rem;" placeholder="Category">
            <button type="submit" style="width:100%;padding:0.7rem;">Update Project</button>
        </form>
    </main>
</body>
</html>
