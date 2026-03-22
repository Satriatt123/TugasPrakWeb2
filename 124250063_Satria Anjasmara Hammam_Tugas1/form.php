<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Form Booking - CINE-BOOK</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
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
          <a href="signup.php" class="top-nav-link">Sign Up</a>
        </div>
      </div>
    </div>
    <div class="red-dashed-line"></div>
        
        <main
      class="profile-wrapper"
      style="
        background-image: url(&quot;asset/brick-wall-with-new-brick.jpg&quot;);
        background-size: cover;
        background-position: center;
      "
    >
    <br>
    <div class="form-container">
    <h2 class="text-center mb-4" style="color: #ff4d4d;">🎥 Book Your Ticket</h2>

    <form action="landing.php" method="GET">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="name" class="form-label text-dark fw-bold">Nama Lengkap</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama..." required />
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label text-dark fw-bold">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="contoh@email.com" required />
                </div>
                
                <div class="mb-3">
                    <label for="phone" class="form-label text-dark fw-bold">Nomor Telepon</label>
                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="Masukkan nomor telepon..." required />
                </div>

                <div class="mb-3">
                    <label class="form-label d-block text-dark fw-bold">Apakah Anda Member?</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="member" id="member-yes" value="yes" />
                        <label class="form-check-label text-dark" for="member-yes">Ya</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="member" id="member-no" value="no" checked />
                        <label class="form-check-label text-dark" for="member-no">Tidak</label>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="movie" class="form-label text-dark fw-bold">Pilih Film</label>
                    <select id="movie" name="movie" class="form-select" required>
                        <option value="">-- Pilih Film --</option>
                        <option value="Attack on Titan">Attack on Titan</option>
                        <option value="(500) Days of Summer">(500) Days of Summer</option>
                        <option value="What's Wrong with Secretary Kim">What's Wrong with Secretary Kim</option>
                        <option value="Interstellar">Interstellar</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="jumlahtiket" class="form-label text-dark fw-bold">Jumlah Tiket</label>
                    <input type="number" class="form-control" id="jmltkt" name="jmltkt" placeholder="Ingin beli berapa tiket....." required />
                </div>

                <div class="mb-4">
                    <label for="date" class="form-label text-dark fw-bold">Tanggal Tayang</label>
                    <input type="date" id="date" name="date" class="form-control" required />
                </div>

                <div class="tombolreset mb-3">
                    <input type="reset" value="Reset Form" />
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-danger w-100 fw-bold py-3 mt-2 shadow">
            BOOK NOW
        </button>
    </form>
</div>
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
