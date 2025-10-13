<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>VACSERA</title>
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap"
    rel="stylesheet"
  />
 <link rel="stylesheet" href="index.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
  <!-- Logo -->
  <div class="navleft">
    <img src="logo1.png" alt="Logo" />
  </div>

  <!-- Hamburger menu for small screens -->
  <div class="menu-toggle" id="menu-toggle" aria-label="Toggle menu" aria-expanded="false" tabindex="0">
    <span></span>
    <span></span>
    <span></span>
  </div>

  <!-- Navigation Links -->
  <div class="menu" id="menu">
    <a href="home.php">Home</a>
    <a href="dashbord.php">Dashboard</a>
    <a href="about.php">About</a>
    <a href="vercerti.php">Verify certificate</a>
    <a href="feq.php">Faq</a>
  </div>

  <!-- Register/Sign in Button -->
  <div class="btn">
    <button>
      <a href="reg2.php" style="text-decoration: none; color: inherit;">Register/Sign in</a>
    </button>
  </div>
</div>


<!-- JavaScript to toggle menu -->
<script>
  const menuToggle = document.getElementById('menu-toggle');
  const menu = document.getElementById('menu');

  menuToggle.addEventListener('click', () => {
    menu.classList.toggle('active');
    // For accessibility
    const expanded = menu.classList.contains('active');
    menuToggle.setAttribute('aria-expanded', expanded);
  });
</script>

</body>
</html>