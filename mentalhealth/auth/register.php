<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

// Cek apakah user sudah login, jika ya, arahkan ke home
if (isset($_SESSION['user'])) {
    header('Location: ../views/home.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    // Mengambil usia sebagai string
    $usia = trim($_POST['usia']); 
    $gender = isset($_POST['gender']) && $_POST['gender'] !== '' ? $_POST['gender'] : null;
    $pekerjaan = trim($_POST['pekerjaan']);

    if (empty($nama) || empty($email) || empty($password)) {
        $error = "Nama, email, dan password harus diisi.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        // Konversi usia ke integer jika tidak kosong, jika kosong atau string non-angka, biarkan null
        $usia_db = !empty($usia) && is_numeric($usia) ? (int)$usia : null;

        $stmt = $pdo->prepare("INSERT INTO users (nama,email,password,usia,gender,pekerjaan) VALUES (?,?,?,?,?,?)");
        try {
            $stmt->execute([$nama, $email, $hash, $usia_db, $gender, $pekerjaan]);
            $_SESSION['user'] = $pdo->lastInsertId();
            header('Location: ../views/home.php');
            exit;
        } catch (Exception $e) {
            $error = "Email mungkin sudah terdaftar.";
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register - MentalHealth</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <style>
    :root {
        --primary-color: #4F46E5; /* Ungu Aksen */
        --dark-bg: #111827;
        --dark-card: #1F2937;
    }

    body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #E8EBFF 0%, #F4F3FF 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        transition: background 0.3s ease;
    }
    
    .auth-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        padding: 30px;
        background: #ffffff;
        transition: box-shadow 0.3s ease;
    }

    .auth-title {
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 25px;
        text-align: center;
    }

    .form-control, .form-select {
        border-radius: 12px;
        padding: 12px 15px;
        border: 1px solid #E0E7FF;
        transition: border-color 0.2s;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.25rem rgba(79, 70, 229, 0.25);
    }

    .btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        border-radius: 12px;
        padding: 10px 15px;
        font-weight: 600;
        transition: background-color 0.2s;
    }

    .btn-primary:hover {
        background-color: #4338CA;
        border-color: #4338CA;
    }
    
    /* Style untuk Pemisah Demografi */
    .demografi-separator {
        border-top: 2px dashed #E0E7FF; /* Garis putus-putus lembut */
        margin-top: 25px;
        padding-top: 20px;
        margin-bottom: 15px;
        text-align: center;
    }
    .demografi-separator p {
        font-size: 0.9rem;
        color: #6B7280;
        margin-bottom: 5px;
    }

    /* Dark Mode Styling */
    .dark-mode body {
        background: var(--dark-bg) !important;
    }

    .dark-mode .auth-card {
        background: var(--dark-card);
        box-shadow: 0 10px 30px rgba(0,0,0,0.4);
    }

    .dark-mode .form-control, .dark-mode .form-select {
        background: #374151;
        border-color: #4B5563;
        color: #E5E7EB;
    }

    .dark-mode .form-control::placeholder {
        color: #9CA3AF;
    }

    .dark-mode .auth-title {
        color: #A5B4FC;
    }

    .dark-mode small, .dark-mode hr {
        color: #D1D5DB;
        border-color: #374151;
    }
    
    .dark-mode small a {
        color: #A5B4FC;
    }
    .dark-mode .demografi-separator {
        border-color: #374151;
    }
    .dark-mode .demografi-separator p {
        color: #9CA3AF;
    }
  </style>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-5 col-md-7">
      <div class="auth-card">
          <h3 class="auth-title">Daftar Akun Baru</h3>
          
                    <?php if(!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?=$error?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
          <form method="post" novalidate>
            <div class="mb-3">
                <input name="nama" class="form-control" placeholder="Nama Lengkap" required>
            </div>
            <div class="mb-3">
                <input name="email" type="email" class="form-control" placeholder="Alamat Email" required>
            </div>
            <div class="mb-3">
                <input name="password" type="password" class="form-control" placeholder="Kata Sandi" required>
            </div>
            
            <div class="demografi-separator">
                <p>Informasi tambahan ini digunakan untuk analisis statistik anonim.</p>
            </div>
            
            <div class="mb-3">
                <input name="usia" type="text" class="form-control" placeholder="Usia Anda (Tahun)">
            </div>

            <div class="mb-3">
                <input name="pekerjaan" class="form-control" placeholder="Pekerjaan Anda">
            </div>
            
            <div class="mb-4">
                <select name="gender" class="form-select">
                    <option value="" disabled selected>Pilih Gender Anda</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
              </div>


            <button type="submit" class="btn btn-primary w-100">Daftar Sekarang</button>
          </form>
          
          <hr class="my-4">
          
          <small class="d-block text-center">
                Sudah punya akun? <a href="login.php" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">Login</a>
            </small>
            
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>