<?php
// ============================================
// 📁 FILE: register.php — Halaman Registrasi User
// 🎯 FUNGSI: Pendaftaran akun baru + UI Cerah + Logo OBGYN
// ============================================

require_once 'config.php';

// Jika sudah login, arahkan ke dashboard
redirect_if_logged_in();

$old = ['username' => '', 'email' => '', 'nama_lengkap' => ''];
$errors = [];
$flash = null;

// ─── Proses POST ─────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('Token keamanan tidak valid. Muat ulang halaman.', 'error');
        header('Location: register.php');
        exit;
    }

    $username     = trim($_POST['username'] ?? '');
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $password     = $_POST['password'] ?? '';
    $confirm      = $_POST['confirm_password'] ?? '';

    // ── Validasi Username ──
    if ($username === '') {
        $errors[] = 'Username wajib diisi.';
    } elseif (strlen($username) < 3) {
        $errors[] = 'Username minimal 3 karakter.';
    } elseif (strlen($username) > 50) {
        $errors[] = 'Username maksimal 50 karakter.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = 'Username hanya boleh berisi huruf, angka, dan underscore (_).';
    }

    // ── Validasi Nama Lengkap ──
    if ($nama_lengkap === '') {
        $errors[] = 'Nama lengkap wajib diisi.';
    } elseif (strlen($nama_lengkap) < 3) {
        $errors[] = 'Nama lengkap minimal 3 karakter.';
    }

    // ── Validasi Email ──
    if ($email === '') {
        $errors[] = 'Email wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    } elseif (strlen($email) > 100) {
        $errors[] = 'Email maksimal 100 karakter.';
    }

    // ── Validasi Password ──
    if ($password === '') {
        $errors[] = 'Password wajib diisi.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }

    if ($password !== $confirm) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    }

    // ── Cek Duplikat di Database ──
    if (empty($errors)) {
        $stmt = $mysqli->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Username sudah digunakan.';
        }
        $stmt->close();

        $stmt = $mysqli->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Email sudah terdaftar.';
        }
        $stmt->close();
    }

    // ── Simpan ke Database ──
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $mysqli->prepare('INSERT INTO users (username, nama_lengkap, email, password) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $username, $nama_lengkap, $email, $hashed_password);

        if ($stmt->execute()) {
            $stmt->close();
            set_flash('Registrasi berhasil! Silakan login dengan akun Anda. 💕', 'success');
            header('Location: login.php');
            exit;
        } else {
            $errors[] = 'Gagal menyimpan data. Coba lagi nanti.';
        }
        $stmt->close();
    }

    // Simpan input lama & errors untuk redirect back
    if (!empty($errors)) {
        $old = ['username' => $username, 'nama_lengkap' => $nama_lengkap, 'email' => $email];
        $_SESSION['reg_errors'] = $errors;
        $_SESSION['reg_old']   = $old;
        header('Location: register.php');
        exit;
    }
}

// Ambil error & old input dari session
if (isset($_SESSION['reg_errors'])) {
    $errors = $_SESSION['reg_errors'];
    unset($_SESSION['reg_errors']);
}
if (isset($_SESSION['reg_old'])) {
    $old = $_SESSION['reg_old'];
    unset($_SESSION['reg_old']);
}

$flash = get_flash();
$mysqli->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Bunda Sehat</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #eb548f;
            --primary-light: #ff6b9d;
            --bg-gradient: linear-gradient(135deg, #fff0f6 0%, #f5e6ff 50%, #ffeef8 100%);
            --card-bg: #ffffff;
            --text: #2d3748;
            --text-light: #718096;
            --input-bg: #fff5fa;
            --input-border: #ffd6e8;
            --shadow: 0 10px 40px rgba(235, 84, 143, 0.15);
            --radius: 20px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Space Grotesk', 'Segoe UI', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: var(--text);
        }

        /* ✅ BACKGROUND ORBS CERAH */
        .bg-layer {
            position: fixed;
            inset: 0;
            z-index: -1;
            overflow: hidden;
        }
        .bg-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.4;
            animation: float-orb 8s ease-in-out infinite;
        }
        .bg-orb:nth-child(1) {
            width: 400px; height: 400px;
            background: var(--primary-light);
            top: -100px; right: -100px;
        }
        .bg-orb:nth-child(2) {
            width: 300px; height: 300px;
            background: #c4b5fd;
            bottom: 10%; left: -50px;
            animation-delay: -3s;
        }
        .bg-orb:nth-child(3) {
            width: 250px; height: 250px;
            background: #ffd6e8;
            top: 60%; right: 15%;
            animation-delay: -5s;
        }
        @keyframes float-orb {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(20px, -30px) scale(1.05); }
        }

        /* ✅ AUTH CARD */
        .auth-card {
            background: var(--card-bg);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 32px 30px 28px;
            width: 100%;
            max-width: 460px;
            text-align: center;
            position: relative;
            z-index: 1;
            border: 2px solid rgba(235, 84, 143, 0.08);
        }

        /* ✅ HEADER - LOGO BULET DI SEBELAH TEKS */
        .auth-header {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }
        .auth-logo-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(235, 84, 143, 0.25);
            border: 2px solid rgba(235, 84, 143, 0.15);
            flex-shrink: 0;
            background: linear-gradient(135deg, #fff0f6, #ffeef8);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-logo-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .auth-header h1 {
            font-size: 26px;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
            line-height: 1.2;
        }

        .auth-sub {
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 24px;
        }

        /* ✅ ALERT */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
            text-align: left;
            line-height: 1.6;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* ✅ FORM */
        .fg { margin-bottom: 16px; text-align: left; }
        .fl {
            display: block;
            color: var(--text);
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 13px;
        }
        .fi-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .fi {
            width: 100%;
            padding: 12px 16px 12px 44px;
            border: 2px solid var(--input-border);
            border-radius: 10px;
            font-size: 14px;
            background: var(--input-bg);
            color: var(--text);
            transition: all 0.3s ease;
            font-family: inherit;
        }
        .fi:focus {
            outline: none;
            border-color: var(--primary);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(235, 84, 143, 0.12);
        }
        .fi::placeholder { color: #b0aec0; }

        .fi-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: var(--primary);
            pointer-events: none;
        }

        /* ✅ HELP TEXT */
        .fh {
            font-size: 11px;
            color: var(--text-light);
            margin-top: 5px;
            margin-left: 2px;
        }

        /* ✅ TOGGLE PASSWORD */
        .pw-toggle {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-light);
            cursor: pointer;
            padding: 4px;
            border-radius: 6px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }
        .pw-toggle:hover { color: var(--primary); }
        .pw-toggle svg { width: 17px; height: 17px; }
        .eye-closed { display: none; }

        /* ✅ PASSWORD STRENGTH */
        .strength-bar {
            height: 4px;
            background: #eee;
            border-radius: 2px;
            margin-top: 8px;
            overflow: hidden;
        }
        .strength-bar-inner {
            height: 100%;
            width: 0%;
            background: var(--primary);
            transition: width 0.3s, background 0.3s;
            border-radius: 2px;
        }
        .strength-text {
            font-size: 11px;
            color: var(--text-light);
            margin-top: 4px;
            text-align: left;
            margin-left: 2px;
        }

        /* ✅ BUTTON */
        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #fff;
            box-shadow: 0 4px 15px rgba(235, 84, 143, 0.3);
            margin-top: 8px;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(235, 84, 143, 0.4);
        }
        .btn:active { transform: translateY(0); }

        /* ✅ LINK */
        .auth-link {
            margin-top: 20px;
            color: var(--text-light);
            font-size: 14px;
        }
        .auth-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }
        .auth-link a:hover { text-decoration: underline; }

        /* ✅ RESPONSIVE */
        @media (max-width: 480px) {
            .auth-card { padding: 28px 20px 24px; }
            .auth-header h1 { font-size: 22px; }
            .auth-logo-icon { width: 36px; height: 36px; }
            .fi { padding: 11px 15px 11px 42px; font-size: 13px; }
        }
    </style>
</head>
<body>

<!-- ✅ Background Orbs Cerah -->
<div class="bg-layer" aria-hidden="true">
    <div class="bg-orb"></div>
    <div class="bg-orb"></div>
    <div class="bg-orb"></div>
</div>

<main class="page-wrap">
<div class="auth-card" role="region" aria-label="Form Registrasi">

    <!-- ✅ LOGO BULET + TEKS (sama kayak login.php) -->
    <div class="auth-header">
        <div class="auth-logo-icon">
            <img src="WhatsApp Image 2026-05-19 at 10.50.47.jpeg" alt="Logo OBGYN">
        </div>
        <h1>Bunda Sehat</h1>
    </div>
    <p class="auth-sub">Buat akun baru untuk memulai</p>

    <!-- Flash message -->
    <?php if ($flash): ?>
    <div class="alert alert-<?php echo $flash['type']; ?>" role="alert">
        <?php echo $flash['msg']; ?>
    </div>
    <?php endif; ?>

    <!-- Error validasi -->
    <?php if (!empty($errors)): ?>
    <div class="alert alert-error" role="alert">
        <?php echo implode('<br>', $errors); ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="register.php" id="reg-form" autocomplete="off">
        <?php echo csrf_field(); ?>

        <!-- Nama Lengkap -->
        <div class="fg">
            <label class="fl" for="nama_lengkap">Nama Lengkap</label>
            <div class="fi-wrap">
                <svg class="fi-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                </svg>
                <input type="text" id="nama_lengkap" name="nama_lengkap" class="fi"
                       placeholder="Nama lengkap Anda" required
                       value="<?php echo htmlspecialchars($old['nama_lengkap'] ?? ''); ?>"
                       minlength="3" maxlength="100">
            </div>
            <p class="fh">Nama asli untuk keperluan profil.</p>
        </div>

        <!-- Username -->
        <div class="fg">
            <label class="fl" for="username">Username</label>
            <div class="fi-wrap">
                <svg class="fi-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                </svg>
                <input type="text" id="username" name="username" class="fi"
                       placeholder="username_anda" required
                       value="<?php echo htmlspecialchars($old['username'] ?? ''); ?>"
                       minlength="3" maxlength="50" pattern="[a-zA-Z0-9_]+">
            </div>
            <p class="fh">Huruf, angka, underscore. Min. 3 karakter.</p>
        </div>

        <!-- Email -->
        <div class="fg">
            <label class="fl" for="reg-email">Email</label>
            <div class="fi-wrap">
                <svg class="fi-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                </svg>
                <input type="email" id="reg-email" name="email" class="fi"
                       placeholder="nama@email.com" required
                       value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>" maxlength="100">
            </div>
        </div>

        <!-- Password -->
        <div class="fg">
            <label class="fl" for="reg-pw">Password</label>
            <div class="fi-wrap">
                <svg class="fi-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                <input type="password" id="reg-pw" name="password" class="fi"
                       placeholder="Min. 6 karakter" required minlength="6">
                <button type="button" class="pw-toggle" aria-label="Tampilkan password">
                    <svg class="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                    </svg>
                    <svg class="eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>
                    </svg>
                </button>
            </div>
            <div class="strength-bar"><div class="strength-bar-inner" id="str-inner"></div></div>
            <p class="strength-text" id="str-text">&nbsp;</p>
        </div>

        <!-- Konfirmasi Password -->
        <div class="fg">
            <label class="fl" for="cpw">Konfirmasi Password</label>
            <div class="fi-wrap">
                <svg class="fi-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                <input type="password" id="cpw" name="confirm_password" class="fi"
                       placeholder="Ulangi password" required>
                <button type="button" class="pw-toggle" aria-label="Tampilkan password">
                    <svg class="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                    </svg>
                    <svg class="eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn">Daftar Akun</button>
    </form>

    <!-- Login Link -->
    <p class="auth-link">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>

</div>
</main>

<script>
// Toggle password visibility
document.querySelectorAll('.pw-toggle').forEach(btn => {
    btn.addEventListener('click', function() {
        const target = this.closest('.fi-wrap').querySelector('input');
        const openIcon = this.querySelector('.eye-open');
        const closedIcon = this.querySelector('.eye-closed');
        
        if (target.type === 'password') {
            target.type = 'text';
            openIcon.style.display = 'none';
            closedIcon.style.display = 'block';
        } else {
            target.type = 'password';
            openIcon.style.display = 'block';
            closedIcon.style.display = 'none';
        }
    });
});

// Password strength indicator
const pwInput = document.getElementById('reg-pw');
const strInner = document.getElementById('str-inner');
const strText = document.getElementById('str-text');

pwInput.addEventListener('input', function() {
    const val = this.value;
    let strength = 0;
    
    if (val.length >= 6) strength++;
    if (val.length >= 10) strength++;
    if (/[A-Z]/.test(val)) strength++;
    if (/[0-9]/.test(val)) strength++;
    if (/[^A-Za-z0-9]/.test(val)) strength++;
    
    const colors = ['#f87171', '#fbbf24', '#fcd34d', '#86efac', '#22c55e'];
    const labels = ['Sangat Lemah', 'Lemah', 'Cukup', 'Kuat', 'Sangat Kuat'];
    
    if (val.length === 0) {
        strInner.style.width = '0%';
        strText.textContent = ' ';
    } else {
        const idx = Math.min(Math.floor((strength - 1) / 2), 4);
        strInner.style.width = Math.min(strength * 20, 100) + '%';
        strInner.style.background = colors[idx];
        strText.textContent = labels[idx];
        strText.style.color = strength <= 2 ? '#dc2626' : '#166534';
    }
});
</script>

</body>
</html>