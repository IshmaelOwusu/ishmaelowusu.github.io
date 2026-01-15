<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ishmael Owusu | Portfolio</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar">
      <div class="logo">My Portfolio</div>
      <ul class="nav-links">
        <li><a href="indexphp" class="active">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="project.php">Projects</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>

      <button id="themeToggle" class="theme-toggle">🌙</button>

    </nav>
  </header>

  <main id="home" class="hero">
    <h1>Ishmael Owusu</h1>
    <p class="subtitle">Web Full-Stack Developer</p>

    <div class="cards">
      <div class="card">
        <div class="icon">💻</div>
        <h3>Frontend Development</h3>
        <p>Building responsive and dynamic user interfaces.</p>
      </div>
      <div class="card">
        <div class="icon">🖥️</div>
        <h3>Backend Development</h3>
        <p>Creating robust backend systems and APIs.</p>
      </div>
      <div class="card">
        <div class="icon">🎨</div>
        <h3>UI/UX Design</h3>
        <p>Designing user-friendly and visually appealing interfaces.</p>
      </div>
      <div class="card">
        <div class="icon">✒️</div>
        <h3>Graphic Design</h3>
        <p>Turning concepts into clean, powerful visuals. Passionate about design that connects and communicates.</p>
      </div>
    </div>

    <section id="contact" class="contact-section">
        <h2>Contact Me</h2>
        <form action="mailto:your-email@example.com" method="post" enctype="text/plain">
            <input type="text" name="name" placeholder="Your Name" required />
            <input type="email" name="email" placeholder="Your Email" required />
            <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
            <button type="submit">Send Message</button>
        </form>
    </section>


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
