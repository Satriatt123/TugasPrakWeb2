<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sign Up | CINE-BOOK</title>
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
        </div>

        <div class="top-menu d-flex align-items-center">
          <a href="form.php" class="top-nav-link">Buy</a>
          <div class="v-line"></div>
          <a href="profile.php" class="top-nav-link">Profile</a>
          <div class="v-line"></div>
          <a href="signup.php" class="top-nav-link active-link">Sign Up</a>
        </div>
      </div>
    </div>
    <div class="red-dashed-line"></div>

    <main class="signup-wrapper bg-brick-wall-light d-flex align-items-center justify-content-center py-5">
      <div class="signup-container my-4 shadow-lg">
        <h1>Create Account</h1>
        <p class="text-muted text-center mb-4">
          Join CINEBOOK to start your cinematic journey
        </p>
        
        <form>
          <div class="form-group">
            <label for="username" class="fw-bold">Username</label>
            <input type="text" id="username" placeholder="Enter your name" required />
          </div>

          <div class="form-group">
            <label for="email" class="fw-bold">Email</label>
            <input type="email" id="email" placeholder="email@example.com" required />
          </div>

          <div class="form-group mb-4">
            <label for="password" class="fw-bold">Password</label>
            <input type="password" id="password" placeholder="••••••••" required />
          </div>

          <button href="index.php" type="submit" class="signup-btn shadow">Sign Up</button>
        </form>
      </div>
    </main>

    <footer class="footer-section">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-4 col-md-6">
            <h3 class="footer-brand">CINE<span>BOOK</span></h3>
            <p class="footer-desc">Solusi pesan tiket bioskop online, streaming tercepat dan termudah. Nikmati pengalaman menonton tanpa antre.</p>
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
              <li><a href="#">News</a></li>
            </ul>
          </div>
          <div class="col-lg-2 col-md-6">
            <h5 class="footer-title">Support</h5>
            <ul class="footer-links">
              <li><a href="#">Help Center</a></li>
              <li><a href="#">Terms of Service</a></li>
              <li><a href="#">Privacy Policy</a></li>
              <li><a href="#">Contact Us</a></li>
            </ul>
          </div>
          <div class="col-lg-4 col-md-6">
            <h5 class="footer-title">Newsletter</h5>
            <p class="footer-desc">Dapatkan info promo dan jadwal film terbaru.</p>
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