<?php
// ============================================
// 📁 FILE: profile.php — Halaman Data Pribadi User
// 🎯 FUNGSI: Tampil data pribadi + edit dengan tombol toggle
// ============================================
require_once 'config.php';

// 1. Cek Login
if (empty($_SESSION['logged_in'])) {
    die('⛔ Anda belum login! Silakan <a href="login.php">Login</a> dulu.');
}

$user_id = $_SESSION['user_id'];
$pesan = '';
$pesan_type = '';

// 2. Proses Simpan Data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $nama   = trim($_POST['nama_lengkap']);
    $hp     = trim($_POST['no_hp']);
    $tgl    = $_POST['tanggal_lahir'];
    $alamat = trim($_POST['alamat']);

    // Validasi sederhana
    if (empty($nama)) {
        $pesan = "❌ Nama lengkap wajib diisi.";
        $pesan_type = "error";
    } else {
        $stmt = $mysqli->prepare("UPDATE users SET nama_lengkap=?, no_hp=?, tanggal_lahir=?, alamat=? WHERE id=?");
        $stmt->bind_param("ssssi", $nama, $hp, $tgl, $alamat, $user_id);
        
        if ($stmt->execute()) {
            $pesan = "✅ Data berhasil disimpan!";
            $pesan_type = "success";
            $_SESSION['username'] = $nama;
        } else {
            $pesan = "❌ Gagal menyimpan data: " . $stmt->error;
            $pesan_type = "error";
        }
        $stmt->close();
    }
}

// 3. Ambil Data Terbaru
$stmt = $mysqli->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Pribadi - Bunda Sehat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background: linear-gradient(135deg, #fff5f7, #f0e6ff); 
            margin: 0; 
            padding: 40px 20px; 
            display: flex; 
            justify-content: center; 
            align-items: flex-start; 
            min-height: 100vh; 
        }
        .card { 
            background: #fff; 
            padding: 35px; 
            border-radius: 16px; 
            box-shadow: 0 8px 25px rgba(235,84,143,0.15); 
            width: 100%; 
            max-width: 480px; 
        }
        h2 { 
            color: #eb548f; 
            text-align: center; 
            margin-bottom: 8px; 
            font-family: Arial Black, sans-serif; 
            font-size: 24px;
        }
        .subtitle {
            text-align: center;
            color: #718096;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .form-group { margin-bottom: 18px; }
        label { 
            display: block; 
            font-weight: 600; 
            margin-bottom: 6px; 
            color: #555; 
            font-size: 14px; 
        }
        label .badge {
            font-size: 11px;
            color: #718096;
            font-weight: 400;
            margin-left: 6px;
        }
        input, textarea { 
            width: 100%; 
            padding: 12px; 
            border: 2px solid #eee; 
            border-radius: 10px; 
            font-size: 14px; 
            box-sizing: border-box; 
            transition: 0.3s; 
            background: #f8f9fa;
        }
        input:not([disabled]):focus, textarea:focus { 
            border-color: #eb548f; 
            outline: none; 
            background: #fff; 
            box-shadow: 0 0 0 3px rgba(235,84,143,0.12);
        }
        input:disabled, textarea:disabled, input[readonly], textarea[readonly] { 
            background: #f8f9fa; 
            cursor: not-allowed; 
            color: #555;
        }
        
        /* Alert */
        .alert { 
            padding: 12px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            text-align: center; 
            font-weight: 500; 
            font-size: 14px;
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
        
        /* Edit Indicator */
        .edit-indicator {
            background: linear-gradient(135deg, #fff3cd, #ffe8a1);
            border: 2px solid #ffc107;
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #856404;
            font-size: 13px;
            font-weight: 500;
        }
        .edit-indicator i { font-size: 16px; }
        
        /* Buttons */
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        button, .btn { 
            flex: 1;
            min-width: 120px;
            padding: 12px 16px; 
            border: none; 
            border-radius: 12px; 
            font-size: 14px; 
            font-weight: 600; 
            cursor: pointer; 
            transition: 0.3s; 
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-decoration: none;
        }
        .btn-primary { 
            background: linear-gradient(135deg, #eb548f, #ff6b9d); 
            color: #fff; 
        }
        .btn-primary:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 5px 15px rgba(235,84,143,0.3); 
        }
        .btn-secondary { 
            background: #6c757d; 
            color: #fff; 
        }
        .btn-secondary:hover { 
            background: #5a6268; 
            transform: translateY(-2px);
        }
        
        /* ✅ TOMBOL KEMBALI - CLEAN TANPA BORDER */
        .btn-outline { 
            background: transparent; 
            color: #718096; 
            border: none;
            text-decoration: none;
            font-weight: 500;
        }
        .btn-outline:hover { 
            background: rgba(235, 84, 143, 0.08); 
            color: #eb548f;
        }
        
        /* Hide elements */
        .hide { display: none !important; }
        
        /* Responsive */
        @media (max-width: 480px) {
            .card { padding: 28px 20px; }
            .button-group { flex-direction: column; }
            button, .btn { width: 100%; }
        }
    </style>
</head>
<body>

<div class="card">
    <h2>📋 Data Pribadi</h2>
    <p class="subtitle">Kelola informasi profil Anda</p>
    
    <?php if($pesan): ?>
        <div class="alert alert-<?php echo $pesan_type === 'error' ? 'error' : 'success'; ?>">
            <?php echo $pesan; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="" id="profileForm">
        
        <!-- Email (Selalu Read-only) -->
        <div class="form-group">
            <label>
                Email 
                <span class="badge">(Tidak bisa diubah)</span>
            </label>
            <input type="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" disabled>
        </div>
        
        <!-- Nama Lengkap -->
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" 
                   name="nama_lengkap" 
                   class="input-editable"
                   value="<?= htmlspecialchars($user['nama_lengkap'] ?? '') ?>" 
                   placeholder="Masukkan nama lengkap" 
                   required 
                   readonly>
        </div>
        
        <!-- No. HP -->
        <div class="form-group">
            <label>No. HP / WhatsApp</label>
            <input type="tel" 
                   name="no_hp" 
                   class="input-editable"
                   value="<?= htmlspecialchars($user['no_hp'] ?? '') ?>" 
                   placeholder="08xxxxxxxxxx" 
                   pattern="[0-9\+\-\s]+"
                   readonly>
        </div>
        
        <!-- Tanggal Lahir -->
        <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date" 
                   name="tanggal_lahir" 
                   class="input-editable"
                   value="<?= htmlspecialchars($user['tanggal_lahir'] ?? '') ?>" 
                   readonly>
        </div>
        
        <!-- Alamat -->
        <div class="form-group">
            <label>Alamat Lengkap</label>
            <textarea name="alamat" 
                      class="input-editable"
                      rows="3" 
                      placeholder="Jl. Contoh No. 123, Kota"
                      required 
                      readonly><?= htmlspecialchars($user['alamat'] ?? '') ?></textarea>
        </div>
        
        <!-- Edit Mode Indicator (hanya muncul saat edit) -->
        <div id="editIndicator" class="edit-indicator hide">
            <i class="fa fa-exclamation-triangle"></i>
            <span>Mode Edit Aktif — Silakan ubah data, lalu klik "Simpan"</span>
        </div>
        
        <!-- Buttons -->
        <div class="button-group">
            <!-- Tombol Edit (muncul saat mode baca) -->
            <button type="button" id="btnEdit" class="btn-primary" onclick="enableEdit()">
                <i class="fa fa-edit"></i> Edit Data
            </button>
            
            <!-- Tombol Simpan (muncul saat mode edit) -->
            <button type="submit" id="btnSave" class="btn-primary hide" name="update_profile">
                <i class="fa fa-save"></i> Simpan
            </button>
            
            <!-- Tombol Batal (muncul saat mode edit) -->
            <button type="button" id="btnCancel" class="btn-secondary hide" onclick="cancelEdit()">
                <i class="fa fa-times"></i> Batal
            </button>
            
            <!-- Tombol Kembali (clean tanpa border) -->
            <a href="rio.php" class="btn-outline">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>

<script>
    const editableInputs = document.querySelectorAll('.input-editable');
    const btnEdit = document.getElementById('btnEdit');
    const btnSave = document.getElementById('btnSave');
    const btnCancel = document.getElementById('btnCancel');
    const editIndicator = document.getElementById('editIndicator');

    let originalValues = {};

    function enableEdit() {
        editableInputs.forEach(input => {
            originalValues[input.name] = input.value;
            input.removeAttribute('readonly');
        });
        btnEdit.classList.add('hide');
        btnSave.classList.remove('hide');
        btnCancel.classList.remove('hide');
        editIndicator.classList.remove('hide');
        if (editableInputs[0]) editableInputs[0].focus();
    }

    function cancelEdit() {
        if (confirm('Yakin ingin membatalkan perubahan?')) {
            editableInputs.forEach(input => {
                input.value = originalValues[input.name] || '';
                input.setAttribute('readonly', 'readonly');
            });
            btnEdit.classList.remove('hide');
            btnSave.classList.add('hide');
            btnCancel.classList.add('hide');
            editIndicator.classList.add('hide');
        }
    }

    editableInputs.forEach(input => {
        input.addEventListener('click', function() {
            if (this.hasAttribute('readonly') && !btnEdit.classList.contains('hide')) {
                btnEdit.style.animation = 'pulse 0.5s';
                setTimeout(() => { btnEdit.style.animation = ''; }, 500);
            }
        });
    });

    const style = document.createElement('style');
    style.textContent = `@keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }`;
    document.head.appendChild(style);
</script>

</body>
</html>