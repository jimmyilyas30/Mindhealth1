<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
if(empty($_SESSION['user'])) header('Location: ../auth/login.php');

// Asumsi $pdo sudah didefinisikan di koneksi.php
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user']]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    // Handle error koneksi/query jika diperlukan
    die("Error mengambil data user: " . $e->getMessage());
}

// Pastikan data ditemukan sebelum melanjutkan
if (!$user) {
    header('Location: ../auth/login.php'); // Redirect jika user tidak ditemukan
    exit;
}

include __DIR__ . '/_header.php';
?>

<style>
/* Style tambahan untuk Profil */
.profile-title {
    font-size: 2.2rem;
    font-weight: 800;
    color: #4F46E5; /* Warna Aksen */
    margin-bottom: 25px;
}

.profile-detail-item {
    padding: 12px 0;
    border-bottom: 1px solid #eef2ff;
}

.profile-detail-item:last-child {
    border-bottom: none;
}

.detail-label {
    font-weight: 600;
    color: #1F2937;
    margin-bottom: 2px;
    font-size: 0.95rem;
}

.detail-value {
    color: #4B5563;
    font-size: 1.1rem;
    padding-left: 20px;
}

/* Dark Mode Adaptation */
.dark-mode .profile-detail-item {
    border-color: #374151;
}
.dark-mode .detail-label {
    color: #E5E7EB;
}
.dark-mode .detail-value {
    color: #D1D5DB;
}
</style>

<div class="container py-5">

    <h2 class="profile-title text-center">Detail Akun Anda</h2>
    <p class="aes-sub text-center mb-5">Informasi pribadi terdaftar dalam sistem.</p>

    <div class="card p-4 mx-auto" style="max-width: 650px;">
        <div class="card-body">
            
            <div class="profile-detail-item">
                <p class="detail-label"><i class="bi bi-person-circle me-2 text-primary"></i> Nama Lengkap:</p>
                <p class="detail-value"><?=htmlspecialchars($user['nama'])?></p>
            </div>

            <div class="profile-detail-item">
                <p class="detail-label"><i class="bi bi-envelope-fill me-2 text-info"></i> Email:</p>
                <p class="detail-value"><?=htmlspecialchars($user['email'])?></p>
            </div>

            <div class="profile-detail-item">
                <p class="detail-label"><i class="bi bi-calendar-check-fill me-2 text-success"></i> Usia:</p>
                <p class="detail-value"><?=htmlspecialchars($user['usia'])?> Tahun</p>
            </div>

            <div class="profile-detail-item">
                <p class="detail-label"><i class="bi bi-gender-ambiguous me-2 text-warning"></i> Gender:</p>
                <p class="detail-value"><?=htmlspecialchars($user['gender'])?></p>
            </div>

            <div class="profile-detail-item">
                <p class="detail-label"><i class="bi bi-briefcase-fill me-2 text-danger"></i> Pekerjaan:</p>
                <p class="detail-value"><?=htmlspecialchars($user['pekerjaan'])?></p>
            </div>
            
        </div>
    </div>
</div>

<?php include '_footer.php'; ?>