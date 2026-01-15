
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
if (!isset($_SESSION['admin'])) {
        header("Location: login.php");
        exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard | Ishmael Owusu</title>
    <link rel="stylesheet" href="../style.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="logo">Admin Dashboard</div>
            <ul class="nav-links">
                <li><a href="../index.php">Home</a></li>
                <li><a href="../about.php">About</a></li>
                <li><a href="../project.php">Projects</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="hero">
        <h1>Add New Project</h1>
        <form action="add_project.php" method="POST" enctype="multipart/form-data" style="max-width:400px;margin:auto;">
            <input type="text" name="title" placeholder="Project Title" required style="width:100%;margin-bottom:1rem;padding:0.7rem;">
            <textarea name="description" placeholder="Project Description" required style="width:100%;margin-bottom:1rem;padding:0.7rem;"></textarea>
            <input type="text" name="icon" placeholder="Emoji Icon (💻, 🎨, etc)" style="width:100%;margin-bottom:1rem;padding:0.7rem;">
            <input type="text" name="link" placeholder="Project Link" style="width:100%;margin-bottom:1rem;padding:0.7rem;">
            <label style="display:block;margin-bottom:1rem;">Project Image (optional):
                <input type="file" name="image" accept="image/*" style="margin-top:0.5rem;">
            </label>
            <button type="submit" style="width:100%;padding:0.7rem;">Add Project</button>
        </form>

        <h2 style="margin-top:2rem;">All Projects</h2>
        <form method="GET" style="max-width:400px;margin:auto 0 2rem auto;">
            <input type="text" name="search" placeholder="Search projects..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" style="width:70%;padding:0.5rem;">
            <button type="submit" style="padding:0.5rem;">Search</button>
        </form>
        <?php
        require_once "../config/db.php";
        $search = $_GET['search'] ?? '';
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $where = $search ? "WHERE title LIKE '%" . $conn->real_escape_string($search) . "%' OR description LIKE '%" . $conn->real_escape_string($search) . "%'" : "";
        $result = $conn->query("SELECT * FROM projects $where ORDER BY id DESC LIMIT $limit OFFSET $offset");
        $totalResult = $conn->query("SELECT COUNT(*) as cnt FROM projects $where");
        $total = $totalResult->fetch_assoc()['cnt'];
        ?>
        <table style="width:100%;max-width:800px;margin:auto;border-collapse:collapse;color:#000;">
            <thead>
                <tr style="background:#f0f0f0;">
                    <th style="padding:0.5rem;border:1px solid #ccc;">ID</th>
                    <th style="padding:0.5rem;border:1px solid #ccc;">Title</th>
                    <th style="padding:0.5rem;border:1px solid #ccc;">Icon</th>
                    <th style="padding:0.5rem;border:1px solid #ccc;">Category</th>
                    <th style="padding:0.5rem;border:1px solid #ccc;">Link</th>
                    <th style="padding:0.5rem;border:1px solid #ccc;">Image</th>
                    <th style="padding:0.5rem;border:1px solid #ccc;">Edit</th>
                    <th style="padding:0.5rem;border:1px solid #ccc;">Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td style='padding:0.5rem;border:1px solid #ccc;'>" . $row['id'] . "</td>";
                    echo "<td style='padding:0.5rem;border:1px solid #ccc;'>" . htmlspecialchars($row['title']) . "</td>";
                    echo "<td style='padding:0.5rem;border:1px solid #ccc;'>" . htmlspecialchars($row['icon']) . "</td>";
                    echo "<td style='padding:0.5rem;border:1px solid #ccc;'>" . htmlspecialchars($row['category'] ?? '') . "</td>";
                    echo "<td style='padding:0.5rem;border:1px solid #ccc;'><a href='" . htmlspecialchars($row['link']) . "' target='_blank'>View</a></td>";
                    echo "<td style='padding:0.5rem;border:1px solid #ccc;'>";
                    if (!empty($row['image'])) {
                        echo "<img src='../images/" . htmlspecialchars($row['image']) . "' alt='Project Image' style='max-width:60px;max-height:60px;cursor:pointer;' onclick=\"window.open('../images/" . htmlspecialchars($row['image']) . "','_blank');\">";
                    }
                    echo "</td>";
                    echo "<td style='padding:0.5rem;border:1px solid #ccc;'>";
                    echo "<a href='edit_project.php?id=" . $row['id'] . "' style='color:blue;'>Edit</a>";
                    echo "</td>";
                    echo "<td style='padding:0.5rem;border:1px solid #ccc;'>";
                    echo "<a href='delete_project.php?id=" . $row['id'] . "' onclick=\"return confirm('Are you sure you want to delete this project?');\" style='color:red;'>Delete</a>";
                    echo "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
        <div style="text-align:center;margin:1rem 0;">
            <?php
            $totalPages = ceil($total / $limit);
            for ($i = 1; $i <= $totalPages; $i++) {
                $active = $i == $page ? 'font-weight:bold;text-decoration:underline;' : '';
                echo "<a href='?page=$i&search=" . urlencode($search) . "' style='margin:0 5px;$active'>$i</a>";
            }
            ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Ishmael Owusu</p>
    </footer>
</body>
</html>
