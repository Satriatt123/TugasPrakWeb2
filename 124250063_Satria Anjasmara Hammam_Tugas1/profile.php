<?php
$user_profile = [
    "nama"     => "Satria Anjasmara Hammam",
    "nim"      => "124250063",
    "kelas"    => "Praktikum Pemrograman Web SI-C",
    "instansi" => "Sistem Informasi '25 | UPNVYK",
    "fun_fact" => "Ga suka sayur"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | CINE-BOOK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
          <a href="profile.php" class="top-nav-link active-link">Profile</a>
          <div class="v-line"></div>
          <a href="signup.php" class="top-nav-link">Sign Up</a>
        </div>
      </div>
    </div>
    <div class="red-dashed-line"></div>
        
    <main class="profile-wrapper bg-brick-wall-light py-5">
        <div class="container d-flex justify-content-center align-items-center h-100">
            <div class="card bg-dark text-white border-secondary shadow-lg w-100" style="max-width: 500px; border-radius: 20px;">
                <div class="card-body text-center py-5">
                    <img src="asset/mukagw.png" class="img-fluid rounded-circle mb-4 border border-3 border-danger shadow" 
                         alt="Profile Picture" style="width: 150px; height: 150px; object-fit: cover;">
                    
                    <h2 class="card-title fw-bold text-uppercase mb-1" style="color: #ff4d4d;"><?php echo $user_profile['nama']; ?></h2>
                    <p class="text-secondary mb-4"><?php echo $user_profile['instansi']?></p>

                    <ul class="list-group list-group-flush bg-transparent text-start mb-4">
                        <li class="list-group-item bg-transparent text-white border-secondary">
                            <small class="text-secondary d-block">NIM</small>
                            <strong><?php echo $user_profile['nim']?></strong>
                        </li>
                        <li class="list-group-item bg-transparent text-white border-secondary">
                            <small class="text-secondary d-block">Kelas</small>
                            <strong><?php echo $user_profile['kelas']?></strong>
                        </li>
                        <li class="list-group-item bg-transparent text-white border-secondary">
                            <small class="text-secondary d-block">Fun Fact</small>
                            <span class="badge bg-danger rounded-pill"><?php echo $user_profile['fun_fact']?></span>
                        </li>
                    </ul>

                    <a href="index.php" class="btn btn-outline-danger w-100 rounded-pill">Kembali ke Home</a>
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
              <a href="https://www.instagram.com/satriaanjas.h/"><img src="/asset/2111463.png" alt="IG" /></a>
              <a href="https://x.com/SatriaAnjasma11"><img src="/asset/733579.png" alt="TW" /></a>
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
</body>
</html>