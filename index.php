<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SkyLink Property Management - Home</title>
  <link rel="icon" href="logo.jpg" type="image/jpeg">
  <style>
    :root {
      --primary-bg: #002366;
      --header-bg: #001a4d;
      --card1-bg: #ff7043; /* orange */
      --card2-bg: #8d6e63; /* brown */
      --card3-bg: #e53935; /* red */
    }

    .theme-green {
      --primary-bg: #00695c;;
      --header-bg:rgb(0, 110, 101);
      --card1-bg:rgb(185, 161, 21);
      --card2-bg: #66bb6a;
      --card3-bg: #4caf50;
    }

    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: var(--primary-bg);
      color: white;
      transition: background 0.3s ease;
    }

    header {
      padding: 1rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: var(--header-bg);
      flex-wrap: wrap;
    }

    .auth-buttons a {
      text-decoration: none;
      background-color: white;
      color: var(--primary-bg);
      padding: 0.4rem 0.9rem;
      border-radius: 6px;
      font-weight: bold;
      font-size: 0.9rem;
      transition: background 0.3s ease;
    }

    .auth-buttons a:hover {
      background-color: #f0f0f0;
    }

    .theme-toggle-btn {
      background: none;
      border: 1px solid white;
      color: white;
      padding: 0.4rem 0.7rem;
      border-radius: 50%;
      font-size: 1.1rem;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .theme-toggle-btn:hover {
      background: rgba(255, 255, 255, 0.2);
    }

    .slider {
      position: relative;
      overflow: hidden;
      height: 400px;
      margin: 1rem auto;
      max-width: 900px;
      text-align: center;
    }

    .slide {
      display: none;
      flex-direction: column;
      align-items: center;
    }

    .slide img {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 8px;
    }

    .slide-text {
      margin-top: 0.7rem;
      background: rgba(0, 0, 0, 0.4);
      padding: 1rem;
      border-radius: 8px;
      max-width: 90%;
    }

    .slide-text h3 {
      margin: 0.5rem 0;
    }

    .slider-btn {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      background: rgba(0, 0, 0, 0.5);
      color: white;
      border: none;
      font-size: 1.5rem;
      padding: 0.5rem 1rem;
      cursor: pointer;
      z-index: 100;
      border-radius: 5px;
    }

    .slider-btn.prev {
      left: 10px;
    }

    .slider-btn.next {
      right: 10px;
    }

    .grid-section {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1rem;
      padding: 2rem;
    }

    .grid-card {
      padding: 1rem;
      border-radius: 8px;
      text-align: center;
      transition: transform 0.3s;
    }

    .grid-card:hover {
      transform: translateY(-5px);
    }

    .grid-card:nth-child(1) {
      background-color: var(--card1-bg);
    }

    .grid-card:nth-child(2) {
      background-color: var(--card2-bg);
    }

    .grid-card:nth-child(3) {
      background-color: var(--card3-bg);
    }

    .bottom-nav {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      background: var(--header-bg);
      display: flex;
      justify-content: space-around;
      padding: 0.5rem 0;
    }

    .bottom-nav a {
      color: white;
      text-align: center;
      font-size: 0.9rem;
      text-decoration: none;
    }

    @media (max-width: 768px) {
      header h2 {
        font-size: 1rem;
      }

      .auth-buttons a {
        font-size: 0.75rem;
        padding: 0.2rem 0.5rem;
      }

      .theme-toggle-btn {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>
  <?php
    session_start();
    if (isset($_SESSION['user_id'])) {
      header("Location: dashboard.php");
      exit();
    }
  ?>

  <header>
    <div style="display: flex; align-items: center; gap: 0.8rem;">
      <img src="logo.jpg" alt="Company Logo" style="width: 32px; height: 32px;">
      <h2 style="margin: 0; font-size: 1.1rem;">SkyLink</h2>
    </div>
    <div style="display: flex; gap: 0.5rem; align-items: center;">
      <div class="auth-buttons">
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
      </div>
      <button onclick="switchTheme()" class="theme-toggle-btn" id="themeIcon">🌙</button>
    </div>
  </header>

  <!-- SLIDER -->
  <div class="slider">
    <button class="slider-btn prev" onclick="prevSlide()">❮</button>
    <div class="slides" id="slides">
      <?php
      include 'config.php';
      $sql = "SELECT * FROM properties ORDER BY created_at DESC LIMIT 10";
      $result = $conn->query($sql);
      while ($row = $result->fetch_assoc()) {
        echo '<div class="slide">';
        echo '<img src="uploads/' . $row['image'] . '" alt="Property">';
        echo '<div class="slide-text">';
        echo '<h3>' . htmlspecialchars($row['title']) . '</h3>';
        echo '<p>' . htmlspecialchars($row['description']) . '</p>';
        echo '<p><strong>Location:</strong> ' . htmlspecialchars($row['location']) . '</p>';
        echo '</div></div>';
      }
      ?>
    </div>
    <button class="slider-btn next" onclick="nextSlide()">❯</button>
  </div>

  <!-- FEATURES GRID -->
  <section class="grid-section">
    <div class="grid-card">
      <h3 style="margin-top: 0;">⏱️ 24/7 Management</h3>
      <p>Reliable property management you can trust.</p>
    </div>
    <div class="grid-card">
      <h3 style="margin-top: 0;">📡 Real-time Updates</h3>
      <p>Track payments, reports, and tenants live.</p>
    </div>
    <div class="grid-card">
      <h3 style="margin-top: 0;">🔒 Secure Platform</h3>
      <p>Security and privacy for all your data.</p>
    </div>
  </section>

  <!-- BOTTOM NAVIGATION -->
  <nav class="bottom-nav">
    <a href="#"><div>🏠<br>Home</div></a>
    <a href="#"><div>📋<br>Listings</div></a>
    <a href="#"><div>📞<br>Support</div></a>
    <a href="#"><div>👤<br>Account</div></a>
  </nav>

  <script>
    // Apply saved theme
    const body = document.body;
    const themeIcon = document.getElementById('themeIcon');

    if (localStorage.getItem('theme') === 'green') {
      body.classList.add('theme-green');
      themeIcon.textContent = '☀️';
    }

    function switchTheme() {
      body.classList.toggle('theme-green');
      const isGreen = body.classList.contains('theme-green');
      themeIcon.textContent = isGreen ? '☀️' : '🌙';
      localStorage.setItem('theme', isGreen ? 'green' : 'default');
    }

    // Slider logic
    let slideIndex = 0;
    const slides = document.querySelectorAll(".slide");

    function showSlide(index) {
      slides.forEach((slide, i) => {
        slide.style.display = i === index ? "flex" : "none";
      });
    }

    function nextSlide() {
      slideIndex = (slideIndex + 1) % slides.length;
      showSlide(slideIndex);
    }

    function prevSlide() {
      slideIndex = (slideIndex - 1 + slides.length) % slides.length;
      showSlide(slideIndex);
    }

    setInterval(nextSlide, 4000);

    document.addEventListener("DOMContentLoaded", () => {
      showSlide(slideIndex);
    });
  </script>
</body>
</html>
