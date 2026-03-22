<?php 
if ($_SERVER["REQUEST_METHOD"] == "GET"){
  $name = $_GET['name'];
  $email = $_GET['email'];
  $phone = $_GET['phone'];
  $movie = $_GET['movie'];
  $date = $_GET['date'];
  $jumlahtiket = $_GET['jmltkt'];
  $statusmember = $_GET['member'];

  if ($statusmember == "yes"){
    $ucapanadmin = "Selamat kamu jadi member SUKI";
  }
  else {
    $ucapanadmin = "Kamu jadi fufufafa";
  }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Booking Success | CINE-BOOK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/style.css" />
  </head>

  <body class="landing-body">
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

    <main class="bg-brick-wall-light d-flex justify-content-center align-items-center flex-grow-1 py-5">
      <div class="card border-0 text-center w-100 bg-transparent" style="max-width: 500px">
        <div class="card-body success-message mx-3">
          <div class="icon-check mb-4">✓</div>
          <h1 class="card-title text-dark">Pemesanan Berhasil!</h1>
          <p class="card-text text-muted">Tiket elektronik Anda telah diterbitkan.</p>

          <div class="confirmation-box shadow-sm">
            <div class="data-item">
              <span>Nama</span>
              <strong><?php echo $name; ?></strong>
            </div>
            <div class="data-item">
              <span>Email</span>
              <strong><?php echo $email; ?></strong>
            </div>
            <div class="data-item">
              <span>Nomor Telepon</span>
              <strong><?php echo $phone; ?></strong>
            </div>
            <div class="data-item">
              <span>Member</span>
              <strong><?php echo $ucapanadmin; ?></strong>
            </div>
            <div class="data-item">
              <span>Judul Film</span>
              <strong><?php echo $movie; ?></strong>
            </div>
            <div class="data-item">
              <span>Jumlah Tiket</span>
              <strong><?php echo $jumlahtiket; ?></strong>
            </div>
            <div class="data-item">
              <span>Tanggal Tayang</span>
              <strong><?php echo $date; ?></strong>
            </div>
          </div>

          <div class="mt-4">
            <a href="index.php" class="btn btn-danger btn-lg rounded-pill px-5 shadow fw-bold">Kembali ke Home</a>
          </div>
        </div>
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
    <script>
      const queryString = window.location.search;
      const urlParams = new URLSearchParams(queryString);

      if (urlParams.get("movie")) { document.getElementById("display-movie").innerText = urlParams.get("movie"); }
      if (urlParams.get("name")) { document.getElementById("display-name").innerText = urlParams.get("name"); }
      if (urlParams.get("email")) { document.getElementById("display-email").innerText = urlParams.get("email"); }
      if (urlParams.get("phone")) { document.getElementById("display-phone").innerText = urlParams.get("phone"); }
      if (urlParams.get("member")) { 
          document.getElementById("display-member").innerText = urlParams.get("member") === "yes" ? "Ya" : "Tidak"; 
      }
      if (urlParams.get("date")) { document.getElementById("display-date").innerText = urlParams.get("date"); }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>