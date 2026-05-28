<?php
// ============================================
// 📁 FILE: rio.php — Halaman Beranda Utama
// 🎯 FUNGSI: Landing page + navigasi + flash message + akses quiz terbatas
// ============================================

require_once 'config.php';
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$username = $_SESSION['username'] ?? 'Pengguna';

// ✅ UPDATE: Link quiz sekarang ke index.php (bukan .html)
$quizLink = $isLoggedIn ? 'games/kuis-bunda/index.php' : 'login.php';
$quizTitle = $isLoggedIn ? 'Mainkan Quiz' : 'Login untuk Main Quiz';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <!-- ✅ SECTION: HEAD & META -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bunda Sehat - Beranda</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  
  <!-- ✅ SECTION: CSS STYLES -->
  <style>
    /* === VARIABEL WARNA & TEMA === */
    :root { --primary:#eb548f; --secondary:#667eea; --bg:linear-gradient(135deg,#fff5f7 0%,#f0e6ff 100%); --card:#fff; --text:#333; --text-light:#666; --radius:16px; }
    
    /* === RESET & GLOBAL === */
    *{box-sizing:border-box;margin:0;padding:0} 
    body{font-family:'Segoe UI',Tahoma,sans-serif;background:var(--bg);color:var(--text);overflow-x:hidden}
    
    /* === ANIMASI BLOB BACKGROUND === */
    .blob{position:fixed;border-radius:50%;filter:blur(80px);opacity:0.15;z-index:-1;pointer-events:none}
    .blob-1{width:400px;height:400px;background:var(--primary);top:-100px;right:-100px;animation:b1 12s ease-in-out infinite}
    .blob-2{width:350px;height:350px;background:#d485a3;bottom:10%;left:-80px;animation:b2 15s ease-in-out infinite}
    .blob-3{width:300px;height:300px;background:#f4a0bb;top:50%;right:10%;animation:b3 10s ease-in-out infinite}
    @keyframes b1{0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(-60px,80px) scale(1.1)}}
    @keyframes b2{0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(50px,-60px) scale(1.15)}}
    @keyframes b3{0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(-40px,40px) scale(0.9)}}
    
    /* === NAVBAR === */
    .navbar{background:#fff;display:flex;align-items:center;justify-content:space-between;padding:15px 50px;position:sticky;top:0;z-index:100;box-shadow:0 2px 20px rgba(235,84,143,0.15)}
    .navbar-brand{display:flex;align-items:center;gap:10px;font-family:Arial Black;font-size:24px;color:var(--primary);text-decoration:none}
    .navbar-brand img{width:45px;height:45px;object-fit:cover;border-radius:50%}
    .navbar-menu{display:flex;align-items:center;gap:25px}
    .nav-link{color:var(--text-light);text-decoration:none;font-size:15px;font-weight:500;transition:0.3s}
    .nav-link:hover,.nav-link.active{color:var(--primary)}
    
    /* === TOMBOL === */
    .btn-primary{background:linear-gradient(135deg,var(--secondary),#764ba2);color:#fff;padding:10px 22px;border-radius:25px;text-decoration:none;font-weight:600;display:inline-flex;align-items:center;gap:8px;transition:0.3s;border:none;cursor:pointer}
    .btn-primary:hover{transform:translateY(-2px);box-shadow:0 5px 15px rgba(102,126,234,0.4)}
    .btn-secondary{background:linear-gradient(135deg,var(--primary),#ff6b9d);color:#fff;padding:14px 30px;border-radius:25px;text-decoration:none;font-weight:600;display:inline-flex;align-items:center;gap:8px;transition:0.3s;box-shadow:0 4px 15px rgba(235,84,143,0.3)}
    .btn-secondary:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(235,84,143,0.4)}
    .btn-outline{background:#fff;color:var(--secondary);padding:14px 30px;border-radius:25px;text-decoration:none;font-weight:600;display:inline-flex;align-items:center;gap:8px;transition:0.3s;border:2px solid var(--secondary);cursor:pointer}
    .btn-outline:hover{background:var(--secondary);color:#fff;transform:translateY(-2px)}
    
    /* === USER NAV (Login/Logout) === */
    .user-nav{display:flex;align-items:center;gap:12px;margin-left:10px}
    .user-avatar{width:36px;height:36px;background:#f0e6ff;border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--secondary);font-size:16px;border:2px solid #d4c5f9;font-weight:600}
    .user-name{color:var(--text-light);font-size:14px;font-weight:500}
    .logout-btn{color:var(--primary);text-decoration:none;font-weight:600;font-size:14px;display:flex;align-items:center;gap:5px;transition:0.3s;padding:6px 12px;border-radius:6px}
    .logout-btn:hover{background:#fde8f0;color:#c0392b}
    
    /* === HERO SECTION === */
    .hero{min-height:85vh;display:flex;align-items:center;padding:60px 50px;gap:50px;flex-wrap:wrap;position:relative;overflow:hidden}
    .hero-content{flex:1;max-width:600px;z-index:2;min-width:300px}
    .hero-welcome{font-size:20px;color:var(--text-light);margin-bottom:10px;font-weight:500}
    .hero-title{font-family:Arial Black;font-size:56px;line-height:1.1;margin-bottom:20px;background:linear-gradient(135deg,var(--primary),var(--secondary));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
    .hero-desc{font-size:16px;color:var(--text-light);line-height:1.8;margin-bottom:25px}
    .hero-info{background:#fff;border-left:4px solid #ffd93d;padding:14px 18px;border-radius:10px;margin-bottom:25px;box-shadow:0 3px 12px rgba(0,0,0,0.05);display:flex;gap:10px;align-items:flex-start;max-width:440px}
    .hero-info-icon{width:36px;height:36px;background:#fff3cd;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0}
    .hero-info-icon i{color:#ff6b6b;font-size:16px}
    .hero-info-text{font-size:13px;color:var(--text-light);line-height:1.5}
    .hero-buttons{display:flex;gap:15px;flex-wrap:wrap}
    .hero-image{flex:1;position:relative;z-index:1;display:flex;justify-content:center;align-items:center;min-width:280px}
    .hero-image video{max-width:100%;height:auto;border-radius:20px;filter:drop-shadow(0 20px 40px rgba(0,0,0,0.1));animation:float 4s ease-in-out infinite}
    .video-sound-btn{position:absolute;bottom:20px;right:20px;background:#fff;border:none;border-radius:50%;width:50px;height:50px;cursor:pointer;box-shadow:0 4px 12px rgba(0,0,0,0.2);z-index:10;display:flex;align-items:center;justify-content:center;transition:0.3s}
    .video-sound-btn:hover{transform:scale(1.1);box-shadow:0 6px 16px rgba(0,0,0,0.3)}
    .video-sound-btn i{font-size:20px;color:#eb548f}
    @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
    
    /* === QUICK LINKS CARDS === */
    .quick-links{max-width:1200px;margin:0 auto 50px;padding:0 20px;display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px}
    .quick-card{background:#fff;padding:30px 25px;border-radius:var(--radius);text-align:center;text-decoration:none;color:var(--text);box-shadow:0 4px 15px rgba(235,84,143,0.08);transition:0.3s;border:2px solid transparent}
    .quick-card:hover{transform:translateY(-8px);border-color:var(--primary);box-shadow:0 12px 30px rgba(235,84,143,0.2)}
    .quick-card i{font-size:40px;color:var(--primary);margin-bottom:15px;display:block}
    .quick-card h3{font-family:Arial Black;font-size:20px;color:var(--primary);margin-bottom:8px}
    .quick-card p{color:var(--text-light);font-size:14px;line-height:1.5}
    
    /* === CONTENT BOX (OBGYN Info) === */
    .content-box{background:#fff;border-radius:var(--radius);padding:25px 30px;margin:0 auto 50px;box-shadow:0 8px 30px rgba(235,84,143,0.1);border-left:4px solid var(--primary);max-width:900px;text-align:center}
    .content-box-header{display:flex;align-items:center;justify-content:center;gap:12px;margin-bottom:15px}
    .content-box-icon{width:45px;height:45px;background:linear-gradient(135deg,var(--primary),#ff6b9d);border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px;flex-shrink:0}
    .content-box h3{font-family:Arial Black;font-size:22px;color:var(--primary);margin:0}
    .content-box p{color:var(--text-light);line-height:1.7;font-size:14px;margin:0;text-align:justify}
    
    /* === DEVELOPERS SECTION === */
    .developers{background:#fff;padding:35px 20px;text-align:center;border-radius:20px;margin:0 auto 40px;box-shadow:0 10px 40px rgba(0,0,0,0.08);max-width:1200px}
    .developers h2{font-family:Arial Black;color:var(--primary);margin-bottom:8px;font-size:24px}
    .developers-sub{color:#aaa;font-size:14px;margin-bottom:20px}
    .team{display:flex;justify-content:center;gap:20px;flex-wrap:wrap}
    .member{text-align:center;background:#fdf2f6;padding:20px 18px;border-radius:16px;box-shadow:0 3px 15px rgba(0,0,0,0.05);transition:0.4s;min-width:130px;border:2px solid transparent}
    .member:hover{transform:translateY(-6px);box-shadow:0 10px 30px rgba(235,84,143,0.2);border-color:#f4a0bb}
    .member img{width:90px;height:90px;object-fit:cover;border-radius:50%;border:3px solid var(--primary);transition:0.3s}
    .member:hover img{border-color:#d485a3}
    .member h5{margin:10px 0 0;color:var(--text-light);font-size:13px}
    .member .role{color:var(--primary);font-size:10px;margin-top:3px;text-transform:uppercase;letter-spacing:1px}
    
    /* === FOOTER (LOGO SUPER KECIL - 140px) === */
    .footer {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 40px 20px 30px;
        background: linear-gradient(135deg, #c7427a, #d485a3);
        color: #fff;
        text-align: center;
        margin-top: 40px;
    }

    .footer-logo-wrapper {
        background: #ffffff;
        border-radius: 50px;
        padding: 12px 22px;
        margin-bottom: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .footer-logo-full img {
        max-width: 140px;
        width: 100%;
        height: auto;
        display: block;
        object-fit: contain;
    }

    .footer-copyright {
        font-size: 14px;
        margin-top: 0;
        opacity: 0.95;
        font-weight: 400;
    }
    
    /* === ANIMASI SCROLL REVEAL === */
    .reveal{opacity:0;transform:translateY(30px);transition:0.6s ease}
    .reveal.visible{opacity:1;transform:translateY(0)}
    
    /* === DROPDOWN MENU === */
    .dropdown{position:relative;display:inline-flex;align-items:center}
    .dropdown-content{display:none;position:absolute;top:100%;left:0;background:#fff;min-width:180px;box-shadow:0 8px 25px rgba(0,0,0,0.1);border-radius:10px;padding:8px 0;z-index:1000;margin-top:0}
    .dropdown-content::before{content:'';position:absolute;top:-10px;left:0;width:100%;height:10px;background:transparent}
    .dropdown:hover .dropdown-content{display:block}
    
    /* === RESPONSIVE MOBILE === */
    @media(max-width:968px){
      .hero{flex-direction:column;padding:40px 20px;text-align:center;gap:30px}
      .hero-content{max-width:100%}
      .hero-info{margin:0 auto 25px}
      .hero-title{font-size:36px}
      .hero-buttons{justify-content:center}
      .navbar{padding:15px 20px;flex-wrap:wrap}
      .navbar-menu{gap:15px;flex-wrap:wrap;justify-content:center}
      .content-box{padding:20px 25px}
      
      /* ✅ Footer Mobile */
      .footer-logo-wrapper{padding:10px 18px}
      .footer-logo-full img{max-width:110px}
      .footer-copyright{font-size:12px}
      .video-sound-btn{width:40px;height:40px;bottom:15px;right:15px}
      .video-sound-btn i{font-size:16px}
    }
  </style>
</head>
<body>

<!-- ✅ SECTION: BACKGROUND ANIMATION -->
<div class="blob blob-1"></div><div class="blob blob-2"></div><div class="blob blob-3"></div>

<!-- ✅ SECTION: NAVBAR (Navigasi Utama) -->
<nav class="navbar">
  <a href="rio.php" class="navbar-brand">
    <img src="WhatsApp Image 2026-05-19 at 10.50.47.jpeg" alt="Logo">
    <span>Bunda Sehat</span>
  </a>
  <div class="navbar-menu">
    <a href="rio.php" class="nav-link active">Beranda</a>
    
    <!-- Dropdown Layanan -->
    <div class="dropdown">
      <button class="nav-link" style="background:none;border:none;cursor:pointer;font-family:inherit;font-size:15px;font-weight:500;color:var(--text-light);display:flex;align-items:center;gap:5px;">
        Layanan <i class="fa fa-caret-down"></i>
      </button>
      <div class="dropdown-content">
        <a href="obsentri.php" style="color:#555;padding:10px 20px;display:block;text-decoration:none;font-size:14px;transition:0.2s;">
          <i class="fa fa-hospital-o" style="margin-right:8px;color:var(--primary)"></i>Obstetri
        </a>
        <a href="Ginekologi.php" style="color:#555;padding:10px 20px;display:block;text-decoration:none;font-size:14px;transition:0.2s;">
          <i class="fa fa-female" style="margin-right:8px;color:var(--primary)"></i>Ginekologi
        </a>
      </div>
    </div>
    
    <a href="about.php" class="nav-link">Tentang Kami</a>
    
    <!-- ✅ TOMBOL MAINKAN QUIZ (KONSISTEN + LOGIN REQUIRED + LINK .php) -->
    <a href="<?php echo $quizLink; ?>" class="btn-primary" title="<?php echo $isLoggedIn ? '' : 'Silakan login dulu untuk mengakses kuis!'; ?>">
      <i class="fa fa-gamepad"></i> <?php echo $quizTitle; ?>
    </a>
    
    <!-- Login/Logout Dinamis (PHP) -->
    <?php if($isLoggedIn): ?>
      <div class="user-nav">
        <a href="profile.php" style="display:flex;align-items:center;gap:10px;text-decoration:none;color:inherit">
          <div class="user-avatar"><?=strtoupper(substr($username,0,1))?></div>
          <span class="user-name"><?=htmlspecialchars($username)?></span>
        </a>
        <a href="logout.php" class="logout-btn"><i class="fa fa-sign-out"></i> Logout</a>
      </div>
    <?php else: ?>
      <a href="login.php" class="nav-link" style="font-weight:600;color:var(--secondary)"><i class="fa fa-sign-in"></i> Login</a>
    <?php endif; ?>
  </div>
</nav>

<!-- ✅ SECTION: FLASH MESSAGE (Notifikasi) -->
<?php if(isset($_SESSION['flash_msg'])): ?>
<div style="max-width:1200px;margin:15px auto;padding:12px 20px;background:<?= $_SESSION['flash_type']==='success'?'#d4edda':'#f8d7da' ?>;color:<?= $_SESSION['flash_type']==='success'?'#155724':'#721c24' ?>;border-radius:8px;text-align:center;font-weight:500;border:1px solid <?= $_SESSION['flash_type']==='success'?'#c3e6cb':'#f5c6cb' ?>">
  <?=htmlspecialchars($_SESSION['flash_msg'])?>
</div>
<?php unset($_SESSION['flash_msg'],$_SESSION['flash_type']); endif; ?>

<!-- ✅ SECTION: HERO (Banner Utama dengan VIDEO + TOMBOL UNMUTE) -->
<section class="hero">
  <div class="hero-content">
    <div class="hero-welcome">Selamat Datang di</div>
    <h1 class="hero-title">Bunda Sehat</h1>
    <p class="hero-desc">Website Edukasi kesehatan ibu & reproduksi wanita yang mudah dipahami dan selalu update.</p>
    <div class="hero-info">
      <div class="hero-info-icon"><i class="fa fa-info-circle"></i></div>
      <div class="hero-info-text"><strong>Info Penting:</strong> Website ini hanya untuk edukasi. Tidak menggantikan konsultasi dokter profesional.</div>
    </div>
    <div class="hero-buttons">
      <a href="obsentri.php" class="btn-secondary"><i class="fa fa-heartbeat"></i> Jelajahi Layanan</a>
      <!-- ✅ TOMBOL MAINKAN QUIZ (KONSISTEN + LOGIN REQUIRED + LINK .php) -->
      <a href="<?php echo $quizLink; ?>" class="btn-outline" title="<?php echo $isLoggedIn ? '' : 'Silakan login dulu untuk mengakses kuis!'; ?>">
        <i class="fa fa-gamepad"></i> <?php echo $quizTitle; ?>
      </a>
    </div>
  </div>
  <div class="hero-image">
    <video autoplay muted loop playsinline poster="BERANDA.png" id="heroVideo">
      <source src="bunda-sehat-intro.mp4" type="video/mp4">
      Browser Anda tidak mendukung tag video.
    </video>
    <button onclick="toggleVideoSound()" class="video-sound-btn" title="Klik untuk nyalakan/mematikan suara">
      <i class="fa fa-volume-off" id="soundIcon"></i>
    </button>
  </div>
</section>

<!-- ✅ SECTION: QUICK LINKS (3 Card Navigasi Cepat) -->
<div class="quick-links">
  <a href="obsentri.php" class="quick-card reveal">
    <i class="fa fa-hospital-o"></i>
    <h3>Layanan Obstetri</h3>
    <p>Kehamilan, persalinan normal/caesar, USG, dan perawatan ibu & bayi.</p>
  </a>
  <a href="Ginekologi.php" class="quick-card reveal">
    <i class="fa fa-female"></i>
    <h3>Layanan Ginekologi</h3>
    <p>Pap smear, deteksi kanker, gangguan menstruasi, infeksi, & KB.</p>
  </a>
  <a href="about.php" class="quick-card reveal">
    <i class="fa fa-users"></i>
    <h3>Tentang Kami</h3>
    <p>Misi, visi, dan tim pengembang di balik layanan Bunda Sehat.</p>
  </a>
</div>

<!-- ✅ SECTION: INFO BOX (Penjelasan OBGYN) -->
<div class="content-box reveal">
  <div class="content-box-header">
    <div class="content-box-icon"><i class="fa fa-stethoscope"></i></div>
    <h3>Apa itu OBGYN?</h3>
  </div>
  <p>OBGYN (Obstetri & Ginekologi) adalah spesialisasi kedokteran yang menangani kesehatan reproduksi wanita, mulai dari kehamilan, persalinan, hingga pencegahan & penanganan penyakit sistem reproduksi secara menyeluruh. Keahlian bersifat preventif dan kuratif. Selain menangani penyakit, dokter ini berperan dalam tindakan pencegahan melalui skrining rutin dan pemberian edukasi terkait kesehatan seksual serta perencanaan keluarga di Indonesia</p>
</div>

<!-- ✅ SECTION: DEVELOPERS (Tim Pengembang) -->
<div class="developers reveal">
  <h2>Pengembang Website</h2>
  <p class="developers-sub">Tim Kreatif Politeknik Negeri Jember</p>
  <div class="team">
    <div class="member"><img src="RIO.jpg" alt="Rio"><h5>Rio</h5></div>
    <div class="member"><img src="AQILAH.jpeg" alt="Aqilah"><h5>Aqilah</h5></div>
    <div class="member"><img src="RUBBI.jpeg" alt="Rubbi"><h5>Rubbi</h5></div>
    <div class="member"><img src="RARA.jpeg" alt="Rara"><h5>Farah</h5></div>
  </div>
</div>

<!-- ✅ SECTION: FOOTER (LOGO DENGAN BACKGROUND PUTIH LONJONG - UKURAN KECIL) -->
<footer class="footer">
    <div class="footer-logo-wrapper">
        <div class="footer-logo-full">
            <img src="logo-polije-full.png" alt="Politeknik Negeri Jember">
        </div>
    </div>
    <p class="footer-copyright">&copy; 2026 Bunda Sehat - Politeknik Negeri Jember. All rights reserved.</p>
</footer>

<!-- ✅ SECTION: JAVASCRIPT (Interaksi) -->
<script>
// Fungsi toggle sound video
function toggleVideoSound(){
  const video = document.getElementById('heroVideo');
  const icon = document.getElementById('soundIcon');
  
  if(video.muted){
    video.muted = false;
    icon.className = 'fa fa-volume-up';
  } else {
    video.muted = true;
    icon.className = 'fa fa-volume-off';
  }
}

// Fungsi animasi scroll reveal
function handleReveal(){
  document.querySelectorAll('.reveal').forEach(el=>{
    if(el.getBoundingClientRect().top < window.innerHeight - 60){
      el.classList.add('visible')
    }
  })
}
window.addEventListener('scroll', handleReveal);
window.addEventListener('load', handleReveal);
</script>

</body>
</html>