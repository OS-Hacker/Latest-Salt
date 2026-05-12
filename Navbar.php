<!DOCTYPE html>
<html lang="en">
<head>
    <?php include('head.php') ?>
</head>
<body>

    <!-- Custom Navbar -->
    <nav class="custom-navbar" data-aos="fade-down" data-aos-duration="800">
      <div class="navbar-container comman-x-spacing">

        <!-- Logo -->
        <a class="navbar-logo" href="#" data-aos="zoom-in" data-aos-delay="100">
          <img src="./assets/images/Logo.png" alt="Logo" style="width: 95px; height: 55px;" />
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggle" id="navToggle" aria-label="Toggle navigation"
          data-aos="fade-left" data-aos-delay="150">
          <span class="hamburger"></span>
          <span class="hamburger"></span>
          <span class="hamburger"></span>
        </button>

        <!-- Navbar Menu -->
        <div class="navbar-menu" id="navbarMenu">

          <!-- Nav Links -->
          <ul class="nav-links">
            <li data-aos="fade-up" data-aos-delay="100"><a class="nav-link active" href="./">Home</a></li>
            <li data-aos="fade-up" data-aos-delay="150"><a class="nav-link" href="Configurator.php">Configurator</a></li>
            <li data-aos="fade-up" data-aos-delay="200"><a class="nav-link" href="#">Service</a></li>
            <li data-aos="fade-up" data-aos-delay="250"><a class="nav-link" href="#">Support</a></li>
            <li data-aos="fade-up" data-aos-delay="300"><a class="nav-link" href="#">Academy</a></li>
            <li data-aos="fade-up" data-aos-delay="350"><a class="nav-link" href="About.php">Company</a></li>
          </ul>

          <!-- Right Actions -->
          <div class="navbar-actions" data-aos="fade-left" data-aos-delay="400">
            <button class="search-btn">
              <i class="fa-solid fa-magnifying-glass"></i>
            </button>
            <button class="contact-btn prime-btn">Contact Us</button>
          </div>

        </div>
      </div>
    </nav>

<?php include('script.php') ?>
</body>
</html>