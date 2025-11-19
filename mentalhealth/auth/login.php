<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

// Cek apakah user sudah login, jika ya, arahkan ke home
if (isset($_SESSION['user'])) {
    header('Location: ../views/home.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    $stmt = $pdo->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user'] = $user['id'];
        header('Location: ../views/home.php');
        exit;
    } else {
        $error = "Email atau password salah.";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - MentalHealth</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  
  <style>
    :root {
        --primary-color: #4F46E5; /* Ungu Aksen */
        --light-bg: #EEF2FF;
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

    .form-control {
        border-radius: 12px;
        padding: 12px 15px;
        border: 1px solid #E0E7FF;
        transition: border-color 0.2s;
    }

    .form-control:focus {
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

    /* Dark Mode Styling (jika Anda menggunakan toggle dark mode) */
    .dark-mode body {
        background: var(--dark-bg) !important;
    }

    .dark-mode .auth-card {
        background: var(--dark-card);
        box-shadow: 0 10px 30px rgba(0,0,0,0.4);
    }

    .dark-mode .form-control {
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
  </style>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-4 col-md-6">
      <div class="auth-card">
          <h3 class="auth-title">Selamat Datang Kembali!</h3>
          
                    <?php if(!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?=$error?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
          <form method="post">
            <div class="mb-3">
                <label for="email" class="form-label visually-hidden">Email</label>
                <input name="email" type="email" class="form-control" id="email" placeholder="Alamat Email" required>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label visually-hidden">Password</label>
                <input name="password" type="password" class="form-control" id="password" placeholder="Kata Sandi" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
          </form>
          
          <hr class="my-4">
          
          <small class="d-block text-center">
                Belum punya akun? <a href="register.php" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">Daftar Sekarang</a>
            </small>
            
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</body>
</html>