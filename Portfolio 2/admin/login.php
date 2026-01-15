
<?php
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



require_once "../config/db.php";
if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: dashboard.php");
            exit();
        }
    }
    echo "Invalid login";
    exit();
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../style.css" />
</head>
<body>
    <main class="hero">
        <h1>Admin Login</h1>
        <form method="POST" action="login.php" style="max-width:350px;margin:auto;">
            <input type="text" name="username" placeholder="Username" required style="width:100%;margin-bottom:1rem;padding:0.7rem;">
            <input type="password" name="password" placeholder="Password" required style="width:100%;margin-bottom:1rem;padding:0.7rem;">
            <button type="submit" style="width:100%;padding:0.7rem;">Login</button>
        </form>
    </main>
</body>
</html>
