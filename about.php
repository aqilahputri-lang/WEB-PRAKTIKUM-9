<?php
// ============================================
// 📁 FILE: about.php — Halaman Tentang Kami
// 🎯 FUNGSI: Menampilkan visi, misi, tim, dan kontak Bunda Sehat
// ============================================

require_once 'config.php';
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$username = $_SESSION['username'] ?? 'Pengguna';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <!-- ✅ SECTION: HEAD & META -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tentang Kami - Bunda Sehat</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  
  <!-- ✅ SECTION: CSS STYLES -->
  <style>
    /* === VARIABEL WARNA & TEMA === */
    :root{--primary:#eb548f;--secondary:#667eea;--bg:linear-gradient(135deg,#fff5f7 0%,#f0e6ff 100%);--card:#fff;--text:#333;--text-light:#666;--radius:16px}
    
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
    
    /* === USER NAV (Login/Logout) === */
    .user-nav{display:flex;align-items:center;gap:12px;margin-left:10px}
    .user-avatar{width:36px;height:36px;background:#f0e6ff;border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--secondary);font-size:16px;border:2px solid #d4c5f9;font-weight:600}
    .user-name{color:var(--text-light);font-size:14px;font-weight:500}
    .logout-btn{color:var(--primary);text-decoration:none;font-weight:600;font-size:14px;display:flex;align-items:center;gap:5px;transition:0.3s;padding:6px 12px;border-radius:6px}
    .logout-btn:hover{background:#fde8f0;color:#c0392b}
    
    /* === PAGE HEADER === */
    .page-header{max-width:1200px;margin:40px auto 20px;padding:0 20px;text-align:center}
    .page-header h1{font-family:Arial Black;font-size:36px;color:var(--primary);margin-bottom:10px}
    .page-header p{color:var(--text-light);font-size:16px;max-width:600px;margin:0 auto}
    
    /* === CONTENT WRAPPER === */
    .content-wrap{max-width:1200px;margin:0 auto;padding:0 20px 50px}
    
    /* === MISSION GRID (Visi, Misi, Nilai) === */
    .mission-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px;margin-bottom:50px}
    .mission-card{background:#fff;border-radius:var(--radius);padding:30px;text-align:center;box-shadow:0 5px 20px rgba(235,84,143,0.08);transition:0.3s}
    .mission-card:hover{transform:translateY(-5px)}
    .mission-card i{font-size:40px;color:var(--primary);margin-bottom:15px;display:block}
    .mission-card h3{font-family:Arial Black;color:var(--primary);margin-bottom:10px;font-size:20px}
    .mission-card p{color:var(--text-light);line-height:1.7;font-size:14px}
    
    /* === TIM PENGEMBANG - LAYOUT HORIZONTAL === */
    .team-section{text-align:center;margin-bottom:40px}
    .team-section h2{font-family:Arial Black;color:var(--primary);margin-bottom:8px;font-size:24px}
    .team-sub{color:#aaa;font-size:14px;margin-bottom:30px}
    .team-list{display:flex;flex-direction:column;gap:20px;max-width:700px;margin:0 auto}
    .member-card{display:flex;align-items:center;gap:25px;background:#fdf2f6;padding:20px 30px;border-radius:20px;box-shadow:0 4px 15px rgba(235,84,143,0.08);transition:0.3s;border:2px solid transparent;text-align:left}
    .member-card:hover{transform:translateX(8px);border-color:#f4a0bb;box-shadow:0 8px 25px rgba(235,84,143,0.15)}
    .member-card img{width:90px;height:90px;object-fit:cover;border-radius:50%;border:3px solid var(--primary);flex-shrink:0;transition:0.3s}
    .member-card:hover img{border-color:#d485a3;transform:scale(1.05)}
    .member-info h5{margin:0 0 5px;color:var(--text);font-size:17px;font-weight:700}
    .member-info .role{color:var(--primary);font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:1px;margin:0}
    
    /* === CONTACT BOX === */
    .contact-box{background:#fff;border-radius:var(--radius);padding:30px;margin:40px auto;max-width:800px;box-shadow:0 5px 20px rgba(235,84,143,0.08);text-align:center}
    .contact-box h3{font-family:Arial Black;color:var(--primary);margin-bottom:15px}
    .contact-box p{color:var(--text-light);line-height:1.7;font-size:14px;margin-bottom:8px}
    .contact-box i{color:var(--primary);margin-right:8px}
    
    /* === FOOTER (LOGO DENGAN BACKGROUND PUTIH LONJONG - UKURAN KECIL) === */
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
    
    /* === DROPDOWN MENU === */
    .dropdown{position:relative;display:inline-flex;align-items:center}
    .dropdown-content{display:none;position:absolute;top:100%;left:0;background:#fff;min-width:180px;box-shadow:0 8px 25px rgba(0,0,0,0.1);border-radius:10px;padding:8px 0;z-index:1000;margin-top:0}
    .dropdown-content::before{content:'';position:absolute;top:-10px;left:0;width:100%;height:10px;background:transparent}
    .dropdown:hover .dropdown-content{display:block}
    
    /* === RESPONSIVE MOBILE === */
    @media(max-width:768px){
      .navbar{padding:15px 20px;flex-wrap:wrap}
      .navbar-menu{gap:15px;flex-wrap:wrap;justify-content:center}
      .page-header h1{font-size:28px}
      .member-card{flex-direction:column;text-align:center;padding:25px 20px}
      .member-card:hover{transform:translateY(-5px)}
      
      /* Footer responsive */
      .footer-logo-wrapper{padding:10px 18px}
      .footer-logo-full img{max-width:110px}
      .footer-copyright{font-size:12px}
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
    <a href="rio.php" class="nav-link">Beranda</a>
    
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
    
    <a href="about.php" class="nav-link active">Tentang Kami</a>
    
    <!-- ✅ TOMBOL MAINKAN (LINK LANGSUNG KE QUIZIZZ) -->
    <a href="https://wayground.com/join/quiz/6a13d624bb51d0e27734b871/start?studentShare=true" class="btn-primary" target="_blank" title="Klik untuk main quiz">
      <i class="fa fa-gamepad"></i> Mainkan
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

<!-- ✅ SECTION: PAGE HEADER (Judul Halaman) -->
<div class="page-header">
  <h1>👥 Tentang Kami</h1>
  <p>Kenali lebih dekat visi, misi, dan tim di balik layanan edukasi kesehatan Bunda Sehat.</p>
</div>

<!-- ✅ SECTION: CONTENT WRAPPER -->
<div class="content-wrap">
  
  <!-- Mission Grid: Visi, Misi, Nilai -->
  <div class="mission-grid">
    <div class="mission-card">
      <i class="fa fa-bullseye"></i>
      <h3>Visi</h3>
      <p>Menjadi platform edukasi kesehatan ibu & reproduksi wanita terpercaya di Indonesia yang mudah diakses oleh semua kalangan.</p>
    </div>
    <div class="mission-card">
      <i class="fa fa-rocket"></i>
      <h3>Misi</h3>
      <p>Menyediakan informasi akurat, meningkatkan kesadaran skrining dini, dan mendukung kesehatan reproduksi melalui edukasi digital.</p>
    </div>
    <div class="mission-card">
      <i class="fa fa-heart"></i>
      <h3>Nilai Kami</h3>
      <p>Kami percaya setiap wanita berhak memahami & merawat kesehatannya.</p>
    </div>
  </div>

  <!-- ✅ SECTION: TIM PENGEMBANG (Layout Horizontal) -->
  <div class="team-section">
    <h2>Tim Pengembang</h2>
    <p class="team-sub">Mahasiswa Politeknik Negeri Jember - Promosi Kesehatan</p>
    
    <div class="team-list">
      <div class="member-card">
        <img src="RIO.jpg" alt="Rio">
        <div class="member-info">
          <h5>Rio Adi Panciestu</h5>
          <p class="role">Promosi Kesehatan/ GOLONGAN D</p>
        </div>
      </div>
      
      <div class="member-card">
        <img src="AQILAH.jpeg" alt="Aqilah">
        <div class="member-info">
          <h5>Aqilah Putri Firdaus</h5>
          <p class="role">Promosi Kesehatan/ GOLONGAN D</p>
        </div>
      </div>
      
      <div class="member-card">
        <img src="RUBBI.jpeg" alt="Rubbi">
        <div class="member-info">
          <h5>Avissah Hayunni Lillahi Rubbi</h5>
          <p class="role">Promosi Kesehatan/ GOLONGAN D</p>
        </div>
      </div>
      
      <div class="member-card">
        <img src="RARA.jpeg" alt="Farahbillah">
        <div class="member-info">
          <h5>Farahbillah Shalloala Aulia</h5>
          <p class="role">Promosi Kesehatan/ GOLONGAN D</p>
        </div>
      </div>
    </div>
  </div>

  <!-- ✅ SECTION: CONTACT BOX (Informasi Kontak) -->
  <div class="contact-box">
    <h3>📍 Hubungi Kami</h3>
    <p><i class="fa fa-map-marker"></i> Jl. Mastrip, Krajan Timur, Sumbersari, Jember, Jawa Timur</p>
    <p><i class="fa fa-phone"></i> (0331) 123456789 (Admin)</p>
    <p><i class="fa fa-envelope"></i> admin@bundasehat.ac.id</p>
    <p><i class="fa fa-clock-o"></i> Senin - Jumat, 08.00 - 16.00 WIB</p>
  </div>
  
</div>

<!-- ✅ SECTION: FOOTER (LOGO DENGAN BACKGROUND PUTIH LONJONG - SAMA KAYAK RIO.PHP) -->
<footer class="footer">
    <div class="footer-logo-wrapper">
        <div class="footer-logo-full">
            <img src="logo-polije-full.png" alt="Politeknik Negeri Jember">
        </div>
    </div>
    <p class="footer-copyright">&copy; 2026 Bunda Sehat - Politeknik Negeri Jember. All rights reserved.</p>
</footer>

</body>
</html>