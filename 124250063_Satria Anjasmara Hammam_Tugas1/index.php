<?php
date_default_timezone_set('Asia/Jakarta');

$movies = [
    ["title" => "Attack on Titan", "img" => "asset/AOT.jpg"],
    ["title" => "(500) Days of Summer", "img" => "asset/28012b2618dfb9c89cd024d9b47eaabe.jpg"],
    ["title" => "What's Wrong with Secretary Kim", "img" => "asset/What's_Wrong_With_Secretary_Kim-P1.jpg"],
    ["title" => "Interstellar", "img" => "asset/interstellar_xlg.jpg"],
];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CINE-BOOK | Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/style.css" />
  </head>
  <body>
    <div class="top-bar">
      <div class="container d-flex justify-content-between align-items-center">
        <div class="social-links d-flex align-items-center gap-2">
          <a class="navbar-brand text-white fw-bold" href="index.php">CINE<span>BOOK</span></a>
          <a class="navbar-logo-top" href="https://www.linkedin.com/in/satria-anjasmara-hammam-a62877224/"><img src="asset/linkedin.png" alt="linkedin" /></a>
          <a class="navbar-logo-top" href="https://www.instagram.com/satriaanjas.h/"><img src="https://img.icons8.com/color/48/instagram-new.png" alt="ig" /></a>
          <a class="navbar-logo-top" href="https://x.com/SatriaAnjasma11"><img src="asset/733579.png" alt="x" /></a>
          <span class="text-white ms-3" style="font-size: 13px; opacity: 1;">
            <?php echo date('d-m-Y H:i:s'); ?>
          </span>
        </div>

        <div class="top-menu d-flex align-items-center">
          <a href="form.php" class="top-nav-link">Buy</a>
          <div class="v-line"></div>
          <a href="profile.php" class="top-nav-link">Profile</a>
          <div class="v-line"></div>
          <a href="signup.php" class="top-nav-link">Sign Up</a>
        </div>
      </div>
    </div>
    <div class="red-dashed-line"></div>

    <section class="hero-section">
      <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="asset/assortment-cinema-elements-red-background-with-copy-space.jpg" class="d-block w-100" alt="Cinema 1" />
          </div>
          <div class="carousel-item">
            <img src="asset/2208.q703.031.F.m004.c7.FP movie film cinema poster banner.jpg" class="d-block w-100" alt="Cinema 2" />
          </div>
        </div>
      </div>
      <div class="hero-overlay">
        <div class="container hero-content-box">
          <h1 class="display-3 fw-bold">Buy Your Film</h1>
          <div class="search-container">
            <form class="d-flex" role="search">
              <input class="form-control me-2" type="search" placeholder="Search film..." />
              <button class="btn btn-danger" type="submit">Search</button>
            </form>
          </div>
          <ul class="hero-nav-links">
            <li><a href="#">Movie</a></li>
            <li><a href="#">TV Show</a></li>
            <li><a href="#">Promotion</a></li>
            <li><a href="#">Membership</a></li>
            <li><a href="#">Food</a></li>
          </ul>
        </div>
      </div>
    </section>

    <section class="movie-section py-5 bg-brick-wall-light">
      <div class="container">
        <div class="custom-movie-header mb-5 p-5 text-center shadow">
          <h2 class="movie-header-title">Trending Movies</h2>
          <p style="color: #000; font-weight: 500">Pilihan film terbaik untuk menemani harimu</p>
        </div>

        <div class="row g-4">
          <?php foreach ($movies as $movie) : ?>
          <div class="col-md-3">
            <div class="card bg-dark text-white h-100 border-secondary shadow">
              <img src="<?php echo $movie['img']; ?>" class="card-img-top" alt="Poster" />
              <div class="card-body text-center d-flex flex-column">
                <h5 class="card-title"><?php echo $movie['title']; ?></h5>
                <form action="landing.php" method="POST" class="mt-auto">
                  <input type="hidden" name="movie" value="<?php echo $movie['title']; ?>" />
                  <button type="submit" class="btn btn-danger w-100 fw-bold mt-2">BOOK NOW</button>
                </form>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <footer class="footer-section">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-4 col-md-6">
            <h3 class="footer-brand">CINE<span>BOOK</span></h3>
            <p class="footer-desc">Solusi pesan tiket bioskop online, streaming tercepat dan termudah.</p>
            <div class="social-icons">
              <a href="https://www.linkedin.com/in/satria-anjasmara-hammam-a62877224/"><img src="asset/linkedin.png" alt="LinkedIn" /></a>
              <a href="https://www.instagram.com/satriaanjas.h/"><img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="IG" /></a>
              <a href="https://x.com/SatriaAnjasma11"><img src="https://cdn-icons-png.flaticon.com/512/733/733579.png" alt="TW" /></a>
            </div>
          </div>
          <div class="col-lg-2 col-md-6">
            <h5 class="footer-title">Navigation</h5>
            <ul class="footer-links">
              <li><a href="index.php">Home</a></li>
              <li><a href="form.php">Buy Ticket</a></li>
              <li><a href="profile.php">Profile</a></li>
            </ul>
          </div>
          <div class="col-lg-4 col-md-6">
            <h5 class="footer-title">Newsletter</h5>
            <div class="input-group mb-3">
              <input type="text" class="form-control bg-dark border-secondary text-white" placeholder="Email Anda" />
              <button class="btn btn-danger" type="button">Subscribe</button>
            </div>
          </div>
        </div>
        <hr class="footer-divider" />
        <div class="footer-bottom">
          <p>&copy; 2026 CINE-BOOK. All rights reserved.</p>
        </div>
      </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>