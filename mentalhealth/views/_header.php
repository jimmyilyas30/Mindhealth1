<?php
// Safe session start
if (session_status() === PHP_SESSION_NONE) session_start();
// Pastikan jalur ini benar
require_once __DIR__ . '/../config/koneksi.php';

// Ambil data user
$userData = null;
if (!empty($_SESSION['user'])) {
    // Gunakan try-catch atau pengecekan koneksi jika diperlukan, 
    // namun kita asumsikan $pdo sudah valid dari koneksi.php.
    $stmt = $pdo->prepare("SELECT id, nama FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user']]);
    $userData = $stmt->fetch();
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>MentalHealth App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="<?= isset($_COOKIE['darkMode']) && $_COOKIE['darkMode'] === 'enabled' ? 'dark-mode' : '' ?>">

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">

        <a class="navbar-brand" href="home.php">
            <i class="bi bi-heart-pulse-fill me-1" style="color: #ffffff;"></i> MentalHealth
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item me-3">
                    <a class="nav-link position-relative" href="edukasi.php">
                        <i class="bi bi-book me-1"></i> Edukasi
                    </a>
                </li>

                <li class="nav-item me-3">
                    <a class="nav-link position-relative" href="skrining_tidur.php">
                        <i class="bi bi-moon-stars me-1"></i> Skrining Tidur
                    </a>
                </li>

                <li class="nav-item me-3">
                    <a class="nav-link position-relative" href="skrining_stres.php">
                        <i class="bi bi-emoji-frown me-1"></i> Skrining Stres
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link position-relative" href="konseling.php">
                        <i class="bi bi-chat-dots me-1"></i> Konseling
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav align-items-center">

                <li class="nav-item me-3">
                    <a class="nav-link" id="modeToggle" href="#" title="Toggle Dark Mode">
                        <i class="bi <?= isset($_COOKIE['darkMode']) && $_COOKIE['darkMode'] === 'enabled' ? 'bi-sun' : 'bi-moon' ?>" id="modeIcon"></i>
                    </a>
                </li>

                <?php if ($userData): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i>
                            <?= htmlspecialchars($userData['nama']) ?>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li>
                                <a class="dropdown-item" href="profil.php">
                                    <i class="bi bi-person me-2"></i> Profil Saya
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="../auth/logout.php">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>

                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link btn btn-sm btn-primary py-1 px-3" href="../auth/login.php" style="color: white !important; font-weight: 600;">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login
                        </a>
                    </li>
                <?php endif; ?>

            </ul>

        </div>
    </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
window.addEventListener('scroll', function() {
    let header = document.querySelector('.navbar');
    // Tambahkan kelas 'scrolled' hanya jika tidak dalam dark-mode, atau atur styling di CSS
    if (window.scrollY > 40) header.classList.add('scrolled');
    else header.classList.remove('scrolled');
});
</script>

<script>
document.getElementById('modeToggle').onclick = function () {
    const body = document.body;
    const icon = document.getElementById('modeIcon');
    const isDarkMode = body.classList.toggle('dark-mode');

    // Update icon
    icon.classList.remove(isDarkMode ? 'bi-moon' : 'bi-sun');
    icon.classList.add(isDarkMode ? 'bi-sun' : 'bi-moon');

    // Simpan preferensi ke cookie
    document.cookie = `darkMode=${isDarkMode ? 'enabled' : 'disabled'}; path=/; max-age=${60 * 60 * 24 * 365}`; // Simpan selama 1 tahun
};

// Pastikan ikon awal sudah benar saat dimuat (di PHP sudah dicek)
document.addEventListener('DOMContentLoaded', function() {
    const body = document.body;
    const icon = document.getElementById('modeIcon');
    if (body.classList.contains('dark-mode')) {
        icon.classList.remove('bi-moon');
        icon.classList.add('bi-sun');
    } else {
        icon.classList.remove('bi-sun');
        icon.classList.add('bi-moon');
    }
});
</script>