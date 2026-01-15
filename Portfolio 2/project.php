<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Projects | Ishmael Owusu</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar">
      <div class="logo">Ishmael Owusu</div>
      <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="project.php" class="active">Projects</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>

      <button id="themeToggle" class="theme-toggle">🌙</button>

    </nav>
  </header>

  <main class="hero">
    <h1>My Projects</h1>
    <p class="subtitle">Some of the things I've built</p>

    <div class="cards" id="category-cards">
      <div class="card category-card" data-category="dues">
        <div class="icon">💰</div>
        <h3>Dues Payment Portal</h3>
        <p>A full-stack system for students to pay dues via mobile money with receipts and admin dashboard.</p>
        <a href="#" class="download-btn">View Projects</a>
      </div>

      <div class="card category-card" data-category="newton">
        <div class="icon">📐</div>
        <h3>Newton’s Method Solver</h3>
        <p>A Python CLI tool to approximate roots of nonlinear equations using calculus.</p>
        <a href="#" class="download-btn">View Projects</a>
      </div>

      <div class="card category-card" data-category="design">
        <div class="icon">✒️</div>
        <h3>Graphic Designing</h3>
        <p>Create visually appealing, brand-consistent designs for brochures, social media, and marketing materials that effectively engage and resonate with target audiences.</p>
        <a href="#" class="download-btn">View Projects</a>
      </div>
    </div>

    <?php
require_once "config/db.php";
$result = $conn->query("SELECT * FROM projects");
?>

<div class="cards">
<?php while ($row = $result->fetch_assoc()): ?>

  <?php if (!empty($row['link'])): ?>
    <a 
      href="<?= htmlspecialchars($row['link']) ?>" 
      class="card-link" 
      target="_blank" 
      rel="noopener noreferrer"
    >
  <?php else: ?>
    <div class="card-link">
  <?php endif; ?>

      <div class="card">
        <div class="icon"><?= htmlspecialchars($row['icon']) ?></div>
        <?php if (!empty($row['image'])): ?>
          <img src="images/<?= htmlspecialchars($row['image']) ?>" alt="Project Image" style="max-width:100%;max-height:120px;display:block;margin:0 auto 1rem;" />
        <?php endif; ?>
        <h3><?= htmlspecialchars($row['title']) ?></h3>
        <p><?= htmlspecialchars($row['description']) ?></p>
      </div>

  <?php if (!empty($row['link'])): ?>
    </a>
  <?php else: ?>
    </div>
  <?php endif; ?>

<?php endwhile; ?>
</div>

  </main>

  <footer>
    <p>&copy; 2025 Ishmael Owusu</p>
  </footer>

  <script>
  const toggleBtn = document.getElementById("themeToggle");
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

  function setTheme(mode) {
    document.body.classList.toggle('light', mode === 'light');
    toggleBtn.textContent = mode === 'light' ? '🌞' : '🌙';
    localStorage.setItem('theme', mode);
  }

  // Load saved theme
  const saved = localStorage.getItem('theme') || (prefersDark ? 'dark' : 'light');
  setTheme(saved);

  toggleBtn.addEventListener("click", () => {
    const current = document.body.classList.contains('light') ? 'light' : 'dark';
    setTheme(current === 'dark' ? 'light' : 'dark');
  });
</script>


</body>
</html>
