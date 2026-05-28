<?php
/*
============================================================
  DASHBOARD.PHP — Halaman terproteksi (hanya untuk user login)
============================================================
*/
require_once 'config.php';

// WAJIB sudah login, jika belum → redirect ke login.php
require_login();

 $flash = get_flash();
 $login_duration = time() - $_SESSION['login_time'];
 $minutes = floor($login_duration / 60);
 $seconds = $login_duration % 60;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — AuthSystem</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="bg-layer" aria-hidden="true">
    <div class="bg-orb"></div>
    <div class="bg-orb"></div>
    <div class="bg-orb"></div>
    <div class="bg-grid"></div>
    <canvas id="particles-canvas"></canvas>
</div>

<main class="page-wrap dash">
<div class="dash">

    <!-- ─── Header ─── -->
    <header class="dash-head">
        <div class="dash-brand">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            <span>AuthSystem</span>
        </div>
        <div class="dash-user">
            <div>
                <div class="dash-uname"><?php echo e($_SESSION['username']); ?></div>
                <div class="dash-email"><?php echo e($_SESSION['email']); ?></div>
            </div>
            <div class="dash-avatar"><?php echo e(mb_strtoupper(mb_substr($_SESSION['username'], 0, 1))); ?></div>
            <a href="logout.php" class="btn-logout" aria-label="Logout">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Keluar
            </a>
        </div>
    </header>

    <!-- ─── Flash Message ─── -->
    <?php if ($flash): ?>
    <div class="alert alert-<?php echo $flash['type']; ?>" role="alert" style="max-width:920px;margin-bottom:22px;">
        <?php echo $flash['msg']; ?>
    </div>
    <?php endif; ?>

    <!-- ─── Welcome ─── -->
    <section class="dash-welcome">
        <h1>Selamat datang, <?php echo e($_SESSION['username']); ?></h1>
        <p>Anda berhasil masuk ke sistem. Halaman ini hanya dapat diakses oleh pengguna yang telah terautentikasi melalui proses login.</p>
    </section>

    <!-- ─── Statistik ─── -->
    <section class="dash-stats" aria-label="Statistik sesi">
        <article class="stat">
            <div class="stat-ico c1">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <div class="stat-lbl">Status Login</div>
            <div class="stat-val" style="color:var(--accent)">Aktif</div>
        </article>
        <article class="stat">
            <div class="stat-ico c2">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="stat-lbl">Durasi Sesi</div>
            <div class="stat-val" id="sesi-timer"><?php echo $minutes . 'm ' . $seconds . 's'; ?></div>
        </article>
        <article class="stat">
            <div class="stat-ico c3">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <div class="stat-lbl">Keamanan</div>
            <div class="stat-val" style="color:#fbbf24">Terlindungi</div>
        </article>
    </section>

    <!-- ─── Info Akun ─── -->
    <section class="dash-info" aria-label="Informasi akun">
        <h3>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            Informasi Akun
        </h3>
        <table class="itbl">
            <tr>
                <td>User ID</td>
                <td>#<?php echo e($_SESSION['user_id']); ?></td>
            </tr>
            <tr>
                <td>Username</td>
                <td><?php echo e($_SESSION['username']); ?></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><?php echo e($_SESSION['email']); ?></td>
            </tr>
            <tr>
                <td>Waktu Login</td>
                <td><?php echo date('d M Y, H:i:s', $_SESSION['login_time']); ?></td>
            </tr>
            <tr>
                <td>Session ID</td>
                <td class="mono"><?php echo e(substr(session_id(), 0, 28)); ?>...</td>
            </tr>
            <tr>
                <td>Hash Algoritma</td>
                <td>bcrypt (PASSWORD_DEFAULT)</td>
            </tr>
        </table>
    </section>

</div>
</main>

<!-- Timer sesi real-time -->
<script>
(function() {
    var t0 = <?php echo $_SESSION['login_time']; ?> * 1000;
    var el = document.getElementById('sesi-timer');
    if (!el) return;
    function tick() {
        var d = Math.floor((Date.now() - t0) / 1000);
        var m = Math.floor(d / 60);
        var s = d % 60;
        el.textContent = m + 'm ' + s + 's';
    }
    tick();
    setInterval(tick, 1000);
})();
</script>
<script src="style.js"></script>
</body>
</html>