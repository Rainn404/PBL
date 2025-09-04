<?php
$page = "home";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sarapan Mie Ayam</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* Body */
body {
  font-family: Arial, sans-serif;
  background: linear-gradient(135deg, #ff9966, #ff5e62);
  color: white;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

/* Navbar */
nav {
  background: rgba(0, 0, 0, 0.4);
  padding: 15px 0;
}

nav ul {
  list-style: none;
  display: flex;
  justify-content: center;
  gap: 30px;
}

nav ul li a {
  text-decoration: none;
  color: white;
  font-weight: bold;
  transition: 0.3s;
}

nav ul li a:hover {
  color: #ffe259;
}

nav ul li a.active {
  border-bottom: 2px solid #ffe259;
}

/* Konten */
main {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 20px;
}

h1 {
  font-size: 2.5rem;
  margin-bottom: 15px;
}

p {
  max-width: 600px;
  font-size: 1.1rem;
  line-height: 1.6;
}

/* Efek Glow */
.glow {
  background: linear-gradient(to right, #fff, #ffe259, #fff);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  animation: glowPulse 2s infinite alternate;
}

@keyframes glowPulse {
  from {
    text-shadow: 0 0 10px #fff, 0 0 20px #ffe259, 0 0 30px #ff6f61;
  }
  to {
    text-shadow: 0 0 20px #fff, 0 0 30px #ffeb3b, 0 0 40px #ff6f61;
  }
}
</style>
<body>
  <!-- Navbar -->
  <nav>
    <ul>
      <li><a href="home.blade.php" class="<?= $page == 'home' ? 'active' : '' ?>">Home</a></li>
      <li><a href="about.blade.php" class="<?= $page == 'about' ? 'active' : '' ?>">About</a></li>
    </ul>
  </nav>

  <!-- Konten -->
  <main>
    <h1 class="glow">🍜 Sarapan Mie Ayam Enak Ga Ya? 🍜</h1>
  </main>
</body>
</html>
