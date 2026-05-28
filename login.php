<?php
// ============================================
// 📁 FILE: login.php — Halaman Login User
// 🎯 FUNGSI: Autentikasi + UI Cerah + Logo OBGYN di Samping Teks
// ============================================

require_once 'config.php';

// Jika sudah login, arahkan ke beranda
redirect_if_logged_in();

$old_email = '';
$flash = null;

// ─── Proses POST (form disubmit) ─────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi CSRF token
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('Token keamanan tidak valid. Muat ulang halaman.', 'error');
        header('Location: login.php');
        exit;
    }

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $errors   = [];

    // Validasi input
    if ($email === '') {
        $errors[] = 'Email wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }
    if ($password === '') {
        $errors[] = 'Password wajib diisi.';
    }

    // Jika validasi lolos, cek ke database
    if (empty($errors)) {
        $stmt = $mysqli->prepare('SELECT id, username, nama_lengkap, email, password FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                session_regenerate_id(true);
                
                $_SESSION['user_id']    = (int) $row['id'];
                $_SESSION['username']   = $row['nama_lengkap'] ?? $row['username'];
                $_SESSION['email']      = $row['email'];
                $_SESSION['logged_in']  = true;
                $_SESSION['login_time'] = time();
                
                $display_name = $row['nama_lengkap'] ?? $row['username'];
                $stmt->close();
                set_flash('Login berhasil! Selamat datang, ' . htmlspecialchars($display_name) . '. 💕', 'success');
                header('Location: rio.php');
                exit;
            } else {
                $errors[] = 'Password salah.';
            }
        } else {
            $errors[] = 'Email tidak terdaftar.';
        }
        $stmt->close();
    }

    if (!empty($errors)) {
        $old_email = $email;
        $_SESSION['login_errors'] = $errors;
        $_SESSION['login_email']  = $email;
        header('Location: login.php');
        exit;
    }
}

$errors = $_SESSION['login_errors'] ?? [];
unset($_SESSION['login_errors']);
$old_email = $_SESSION['login_email'] ?? $old_email;
unset($_SESSION['login_email']);

$flash = get_flash();
$mysqli->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Bunda Sehat</title>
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
            padding: 40px 38px 36px;
            width: 100%;
            max-width: 420px;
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
            margin-bottom: 28px;
        }

        /* ✅ ALERT / FLASH MESSAGE */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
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
        .fg { margin-bottom: 20px; text-align: left; }
        .fl {
            display: block;
            color: var(--text);
            font-weight: 600;
            margin-bottom: 7px;
            font-size: 14px;
        }
        .fi-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .fi {
            width: 100%;
            padding: 13px 16px 13px 46px;
            border: 2px solid var(--input-border);
            border-radius: 12px;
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
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: var(--primary);
            pointer-events: none;
        }

        /* ✅ TOGGLE PASSWORD */
        .pw-toggle {
            position: absolute;
            right: 14px;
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
        .pw-toggle svg { width: 18px; height: 18px; }
        .eye-closed { display: none; }

        /* ✅ BUTTON */
        .btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #fff;
            box-shadow: 0 4px 15px rgba(235, 84, 143, 0.3);
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(235, 84, 143, 0.4);
        }
        .btn:active { transform: translateY(0); }

        /* ✅ LINK REGISTER */
        .auth-link {
            margin-top: 22px;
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
            .auth-card { padding: 32px 22px 28px; }
            .auth-header h1 { font-size: 22px; }
            .auth-logo-icon { width: 36px; height: 36px; }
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
<div class="auth-card" role="region" aria-label="Form Login">

    <!-- ✅ LOGO BULET KECIL DI SEBELAH TEKS "Bunda Sehat" -->
    <div class="auth-header">
        <div class="auth-logo-icon">
            <img src="WhatsApp Image 2026-05-19 at 10.50.47.jpeg" alt="Logo OBGYN">
        </div>
        <h1>Bunda Sehat</h1>
    </div>
    <p class="auth-sub">Masuk ke akun Anda untuk melanjutkan</p>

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

    <form method="POST" action="login.php" id="login-form" autocomplete="on">
        <?php echo csrf_field(); ?>

        <!-- Email Input -->
        <div class="fg">
            <label class="fl" for="email">Email</label>
            <div class="fi-wrap">
                <svg class="fi-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                </svg>
                <input type="email" id="email" name="email" class="fi"
                       placeholder="nama@email.com" required
                       value="<?php echo htmlspecialchars($old_email); ?>">
            </div>
        </div>

        <!-- Password Input -->
        <div class="fg">
            <label class="fl" for="pw">Password</label>
            <div class="fi-wrap">
                <svg class="fi-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                <input type="password" id="pw" name="password" class="fi"
                       placeholder="Masukkan password" required>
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
        <button type="submit" class="btn">Masuk</button>
    </form>

    <!-- Register Link -->
    <p class="auth-link">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>

</div>
</main>

<script>
// Toggle password visibility
document.querySelector('.pw-toggle').addEventListener('click', function() {
    const input = document.getElementById('pw');
    const openIcon = this.querySelector('.eye-open');
    const closedIcon = this.querySelector('.eye-closed');

    if (input.type === 'password') {
        input.type = 'text';
        openIcon.style.display = 'none';
        closedIcon.style.display = 'block';
    } else {
        input.type = 'password';
        openIcon.style.display = 'block';
        closedIcon.style.display = 'none';
    }
});
</script>

</body>
</html>