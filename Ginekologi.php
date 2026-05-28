<?php
require_once 'config.php';
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$username = $_SESSION['username'] ?? 'Pengguna';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Layanan Ginekologi - Bunda Sehat</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
:root{--primary:#9b59b6;--secondary:#667eea;--bg:linear-gradient(135deg,#f8f4ff 0%,#f0e6ff 100%);--card:#fff;--text:#333;--text-light:#666;--radius:16px}
*{box-sizing:border-box;margin:0;padding:0}body{font-family:'Segoe UI',Tahoma,sans-serif;background:var(--bg);color:var(--text);overflow-x:hidden}
.blob{position:fixed;border-radius:50%;filter:blur(80px);opacity:0.12;z-index:-1;pointer-events:none}
.blob-1{width:400px;height:400px;background:#9b59b6;top:-100px;right:-100px;animation:b1 12s ease-in-out infinite}.blob-2{width:350px;height:350px;background:#d485a3;bottom:10%;left:-80px;animation:b2 15s ease-in-out infinite}.blob-3{width:300px;height:300px;background:#f4a0bb;top:50%;right:10%;animation:b3 10s ease-in-out infinite}
@keyframes b1{0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(-60px,80px) scale(1.1)}}@keyframes b2{0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(50px,-60px) scale(1.15)}}@keyframes b3{0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(-40px,40px) scale(0.9)}}
.navbar{background:#fff;display:flex;align-items:center;justify-content:space-between;padding:15px 50px;position:sticky;top:0;z-index:100;box-shadow:0 2px 20px rgba(155,89,182,0.15)}
.navbar-brand{display:flex;align-items:center;gap:10px;font-family:Arial Black;font-size:24px;color:var(--primary);text-decoration:none}
.navbar-brand img{width:45px;height:45px;object-fit:cover;border-radius:50%}
.navbar-menu{display:flex;align-items:center;gap:25px}
.nav-link{color:var(--text-light);text-decoration:none;font-size:15px;font-weight:500;transition:0.3s}
.nav-link:hover,.nav-link.active{color:var(--primary)}
.btn-primary{background:linear-gradient(135deg,var(--secondary),#764ba2);color:#fff;padding:10px 22px;border-radius:25px;text-decoration:none;font-weight:600;display:inline-flex;align-items:center;gap:8px;transition:0.3s;border:none;cursor:pointer}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 5px 15px rgba(102,126,234,0.4)}
.user-nav{display:flex;align-items:center;gap:12px;margin-left:10px}
.user-avatar{width:36px;height:36px;background:#f0e6ff;border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--secondary);font-size:16px;border:2px solid #d4c5f9;font-weight:600}
.user-name{color:var(--text-light);font-size:14px;font-weight:500}
.logout-btn{color:var(--primary);text-decoration:none;font-weight:600;font-size:14px;display:flex;align-items:center;gap:5px;transition:0.3s;padding:6px 12px;border-radius:6px}
.logout-btn:hover{background:#fde8f0;color:#c0392b}
.page-header{max-width:1200px;margin:40px auto 20px;padding:0 20px;text-align:center}
.page-header h1{font-family:Arial Black;font-size:36px;color:var(--primary);margin-bottom:10px}
.page-header p{color:var(--text-light);font-size:16px;max-width:600px;margin:0 auto}
.content-wrap{max-width:1200px;margin:0 auto;padding:0 20px 50px}
.info-card{background:#fff;border-radius:var(--radius);padding:25px;margin-bottom:40px;box-shadow:0 5px 20px rgba(155,89,182,0.08);border-left:4px solid var(--primary)}
.info-card h3{font-family:Arial Black;color:var(--primary);margin-bottom:10px}
.info-card p{color:var(--text-light);line-height:1.7;font-size:14px}
.grid{display:grid;grid-template-columns:repeat(2,1fr);gap:25px;margin-top:20px}
.card{background:#fff;border-radius:var(--radius);padding:25px;box-shadow:0 4px 12px rgba(155,89,182,0.08);transition:0.3s;border:2px solid transparent;display:flex;flex-direction:column;align-items:center;text-align:center;min-height:340px}
.card:hover{transform:translateY(-6px);border-color:var(--primary);box-shadow:0 10px 25px rgba(155,89,182,0.15)}
.card i{font-size:36px;color:var(--primary);margin-bottom:15px;display:block}
.card h4{color:var(--text);font-size:16px;margin-bottom:12px;font-weight:700;font-family:Arial Black,sans-serif;text-align:center;width:100%}
.card p{color:var(--text-light);font-size:14px;line-height:1.7;margin:0;flex:1;text-align:justify;text-align-last:center;padding:0 5px}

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

.dropdown{position:relative;display:inline-flex;align-items:center}
.dropdown-content{display:none;position:absolute;top:100%;left:0;background:#fff;min-width:180px;box-shadow:0 8px 25px rgba(0,0,0,0.1);border-radius:10px;padding:8px 0;z-index:1000;margin-top:0}
.dropdown-content::before{content:'';position:absolute;top:-10px;left:0;width:100%;height:10px;background:transparent}
.dropdown:hover .dropdown-content{display:block}

@media(max-width:768px){
  .navbar{padding:15px 20px;flex-wrap:wrap}
  .navbar-menu{gap:15px;flex-wrap:wrap;justify-content:center}
  .page-header h1{font-size:28px}
  .grid{grid-template-columns:1fr}
  .card{min-height:auto}
  
  /* Footer responsive */
  .footer-logo-wrapper{padding:10px 18px}
  .footer-logo-full img{max-width:110px}
  .footer-copyright{font-size:12px}
}
</style>
</head>
<body>
<div class="blob blob-1"></div><div class="blob blob-2"></div><div class="blob blob-3"></div>

<nav class="navbar">
  <a href="rio.php" class="navbar-brand"><img src="WhatsApp Image 2026-05-19 at 10.50.47.jpeg" alt="Logo"><span>Bunda Sehat</span></a>
  <div class="navbar-menu">
    <a href="rio.php" class="nav-link">Beranda</a>
    <div class="dropdown">
      <button class="nav-link" style="background:none;border:none;cursor:pointer;font-family:inherit;font-size:15px;font-weight:500;color:var(--text-light);display:flex;align-items:center;gap:5px;">
        Layanan <i class="fa fa-caret-down"></i>
      </button>
      <div class="dropdown-content">
        <a href="obsentri.php" style="color:#555;padding:10px 20px;display:block;text-decoration:none;font-size:14px;transition:0.2s;"><i class="fa fa-hospital-o" style="margin-right:8px;color:var(--primary)"></i>Obstetri</a>
        <a href="Ginekologi.php" style="color:#555;padding:10px 20px;display:block;text-decoration:none;font-size:14px;transition:0.2s;"><i class="fa fa-female" style="margin-right:8px;color:var(--primary)"></i>Ginekologi</a>
      </div>
    </div>
    <a href="about.php" class="nav-link">Tentang Kami</a>
    
    <!-- ✅ TOMBOL MAINKAN (LINK LANGSUNG KE QUIZIZZ) -->
    <a href="https://wayground.com/join/quiz/6a13d624bb51d0e27734b871/start?studentShare=true" class="btn-primary" target="_blank" title="Klik untuk main quiz">
      <i class="fa fa-gamepad"></i> Mainkan
    </a>
    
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

<div class="page-header">
  <h1>🌸 Layanan Ginekologi</h1>
  <p>Kesehatan reproduksi wanita: pencegahan, deteksi dini, & penanganan gangguan organ intim.</p>
</div>

<div class="content-wrap">
  <div class="info-card">
    <h3>Apa itu Ginekologi?</h3>
    <p>Ginekologi menangani kesehatan sistem reproduksi wanita (rahim, ovarium, vagina, payudara). Fokus pada skrining rutin, penanganan infeksi, gangguan menstruasi, mioma, kista, endometriosis, serta konsultasi keluarga berencana (KB).</p>
  </div>
  
  <div class="grid">
    <div class="card"><i class="fa fa-female"></i><h4>Pap Smear</h4><p>Pap Smear adalah pemeriksaan untuk mendeteksi dini kanker serviks pada wanita. Pemeriksaan dilakukan dengan mengambil sampel sel dari leher rahim untuk diperiksa di laboratorium. Deteksi dini membantu meningkatkan peluang pengobatan yang lebih baik.</p></div>
    <div class="card"><i class="fa fa-shield"></i><h4>Deteksi Kanker</h4><p>Deteksi Kanker bertujuan menemukan tanda awal kanker pada organ reproduksi wanita. Pemeriksaan dilakukan melalui tes medis seperti USG, pap smear, atau pemeriksaan laboratorium. Dengan deteksi dini, penanganan kanker dapat dilakukan lebih cepat dan efektif.</p></div>
    <div class="card"><i class="fa fa-calendar"></i><h4>Gangguan Menstruasi</h4><p>Gangguan Menstruasi adalah kondisi ketika siklus haid tidak normal, seperti nyeri berlebihan atau haid tidak teratur. Gangguan ini dapat disebabkan oleh faktor hormon, stres, maupun penyakit tertentu. Penanganan dilakukan sesuai penyebab agar siklus menstruasi kembali normal.</p></div>
    <div class="card"><i class="fa fa-exclamation-triangle"></i><h4>Infeksi Reproduksi</h4><p>Infeksi Reproduksi adalah infeksi yang menyerang organ reproduksi wanita akibat bakteri, virus, atau jamur. Gejalanya dapat berupa gatal, nyeri, atau keputihan yang tidak normal. Pengobatan dilakukan agar infeksi tidak menyebabkan komplikasi lebih lanjut.</p></div>
    <div class="card"><i class="fa fa-circle-o"></i><h4>Kista Ovarium</h4><p>Kista Ovarium adalah kantung berisi cairan yang tumbuh pada ovarium atau indung telur. Sebagian besar kista bersifat jinak, namun tetap perlu dipantau secara rutin. Penanganan dilakukan sesuai ukuran dan gejala yang dialami pasien.</p></div>
    <div class="card"><i class="fa fa-plus-square"></i><h4>Miom / Fibroid</h4><p>Miom adalah tumor jinak yang tumbuh pada dinding rahim wanita. Kondisi ini dapat menyebabkan nyeri panggul dan menstruasi berlebihan. Penanganan dilakukan melalui obat-obatan atau tindakan medis tertentu.</p></div>
    <div class="card"><i class="fa fa-medkit"></i><h4>Endometriosis</h4><p>Endometriosis adalah kondisi ketika jaringan mirip lapisan rahim tumbuh di luar rahim. Penyakit ini dapat menyebabkan nyeri haid yang berat dan gangguan kesuburan. Pengobatan dilakukan untuk mengurangi nyeri dan mencegah komplikasi.</p></div>
    <div class="card"><i class="fa fa-users"></i><h4>Konsultasi KB</h4><p>Konsultasi KB merupakan layanan untuk membantu wanita memilih metode kontrasepsi yang sesuai. Konsultasi dilakukan berdasarkan kondisi kesehatan dan kebutuhan pasien. Tujuannya agar penggunaan KB lebih aman dan efektif.</p></div>
  </div>
</div>

<!-- ✅ FOOTER (LOGO DENGAN BACKGROUND PUTIH LONJONG - SAMA KAYAK RIO.PHP) -->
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