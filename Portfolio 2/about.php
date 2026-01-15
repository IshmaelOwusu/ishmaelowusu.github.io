<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About | Ishmael Owusu</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    .profile-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 1rem;
      margin-top: 2rem;
      animation: fadeIn 1s ease;
    }

    .profile-container img {
      width: 200px;
      height: auto;
    }

    .download-btn {
      display: inline-block;
      margin-top: 1rem;
      padding: 0.6rem 1.5rem;
      border: none;
      border-radius: 8px;
      background-color: #38f285;
      color: #000;
      font-weight: 600;
      text-decoration: none;
      transition: background 0.3s;
    }

    .download-btn:hover {
      background-color: #2dc36b;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <header>
    <nav class="navbar">
      <div class="logo">My Portfolio</div>
      <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php" class="active">About</a></li>
        <li><a href="project.php">Projects</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>

      <button id="themeToggle" class="theme-toggle">🌙</button>


    </nav>
  </header>

  <main class="hero">
    <h1>About Me</h1>
    <p class="subtitle">Full-Stack Developer | Student @ University of Energy and Natural Resources (UENR)</p>

    <!-- Profile Image + CV Button -->
    <div class="profile-container">
      <img src="images/me3.png" alt="Ishmael Owusu" />
      <a href="assets/Ishmael_Owusu_CV.pdf" class="download-btn" download>📄 Download CV</a>
    </div>

    <div class="cards">
      <div class="card">
        <div class="icon">👨‍🎓</div>
        <h3>Education</h3>
        <p>Computer Science student at University of Energy and Natural Resources.</p>
      </div>

      <div class="card">
        <div class="icon">🧠</div>
        <h3>Skills</h3>
        <p>HTML, CSS, JavaScript, PHP, Python, Java, MySQL, Git, APIs, Graphic Design</p>
      </div>

      <div class="card">
        <div class="icon">🚀</div>
        <h3>Interests</h3>
        <p>Web development, automation tools, AI, and problem-solving using tech.</p>
      </div>

      <div class="card">
        <div class="icon">🛠️</div>
        <h3>Tools I Use</h3>
        <p>VS Code, XAMPP, GitHub, Figma, Postman, Terminal, Chrome DevTools, Adobe Photoshop, Adobe Illustrator, Affinity</p>
      </div>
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
