<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
// Redirect jika user belum login, atau tetap izinkan akses, tergantung kebutuhan Anda.
if(empty($_SESSION['user'])) header('Location: ../auth/login.php');

include __DIR__ . '/_header.php'; // Menggunakan _header.php yang baru dan estetik
?>

<style>
/* ============================================================
   ================= CUSTOM STYLE UNTUK HOME ====================
   ============================================================ */

/* Hero Section */
.hero-section {
    padding: 100px 0; /* Padding lebih besar */
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    line-height: 1.2;
    color: #1F2937; /* Dark text */
    letter-spacing: -1.5px;
}

.hero-subtitle {
    font-size: 1.25rem;
    color: #6B7280;
}

.hero-btn {
    padding: 14px 30px;
    font-size: 1.1rem;
    font-weight: 600;
    border-radius: 12px;
    transition: all 0.3s ease;
}

/* Button Primary (Warna Aksen) */
.hero-btn.btn-primary {
    background: linear-gradient(90deg, #6D83F2, #4F46E5);
    border: none;
    box-shadow: 0 8px 20px rgba(79, 70, 229, 0.35);
}
.hero-btn.btn-primary:hover {
    box-shadow: 0 10px 25px rgba(79, 70, 229, 0.5);
    transform: translateY(-2px);
}

/* Button Secondary */
.hero-btn.btn-outline-secondary {
    color: #4F46E5;
    border: 2px solid #4F46E5;
    background-color: transparent;
}
.hero-btn.btn-outline-secondary:hover {
    background-color: #EEF2FF; /* Light background on hover */
    color: #3b30c4;
    border-color: #3b30c4;
}


/* Feature Cards (Menggunakan style Card Aesthetic) */
.card-aes-feature {
    padding: 30px;
    border-radius: 18px;
    border: 1px solid #E0E7FF;
    background-color: #ffffff;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    height: 100%; /* Agar semua card tingginya sama */
}

.card-aes-feature:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(79, 70, 229, 0.1);
    border-color: #A5B4FC;
}

.card-icon {
    font-size: 2rem;
    color: #4F46E5;
    margin-bottom: 15px;
}

.feature-title {
    font-weight: 700;
    font-size: 1.35rem;
    color: #1F2937;
}

/* Dark Mode Adaptation */
.dark-mode .hero-title { color: #F3F4F6; }
.dark-mode .hero-subtitle { color: #D1D5DB; }
.dark-mode .card-aes-feature { 
    background-color: #1F2937; 
    border-color: #374151; 
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}
.dark-mode .card-aes-feature:hover {
    box-shadow: 0 10px 25px rgba(79, 70, 229, 0.2);
}
.dark-mode .feature-title { color: #F3F4F6; }

</style>

<div class="container hero-section">
    <div class="row align-items-center">
        <div class="col-md-6 mb-5 mb-md-0">
            <h1 class="hero-title">
                Jaga Kesehatan Mentalmu<br>Mulai dari Dirimu.
            </h1>
            <p class="hero-subtitle mt-4">
                Dapatkan edukasi, lakukan skrining mandiri, dan akses konseling online dengan tampilan modern dan nyaman.
            </p>
            <div class="mt-5">
                <a class="btn btn-primary hero-btn me-3" href="skrining_stres.php">
                    <i class="bi bi-clipboard2-pulse me-1"></i> Mulai Skrining
                </a>
                <a class="btn btn-outline-secondary hero-btn" href="edukasi.php">
                    <i class="bi bi-book me-1"></i> Baca Edukasi
                </a>
            </div>
        </div>

        <div class="col-md-6 text-center">
            <img src="../assets/img/hero-mentalhealth.png" class="img-fluid" alt="Mental Health Illustration">
        </div>
    </div>
</div>

<div class="container py-5">
    <h2 class="aes-section-title mb-5 text-center">Fitur Utama Kami 🌟</h2>
    
    <div class="row g-4">

        <div class="col-md-4">
            <a href="skrining_tidur.php" style="text-decoration: none;">
                <div class="card-aes-feature">
                    <i class="bi bi-bandaid-fill card-icon"></i>
                    <h5 class="feature-title">Skrining Mandiri</h5>
                    <p class="aes-text">Deteksi dini gejala stres, cemas, dan gangguan tidur dengan kuesioner singkat dan terpercaya.</p>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="edukasi.php" style="text-decoration: none;">
                <div class="card-aes-feature">
                    <i class="bi bi-journal-text card-icon" style="color: #10B981;"></i>
                    <h5 class="feature-title">Edukasi Mental</h5>
                    <p class="aes-text">Artikel singkat dan informatif tentang topik kesehatan mental yang mudah dipahami dan relevan.</p>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="konseling.php" style="text-decoration: none;">
                <div class="card-aes-feature">
                    <i class="bi bi-chat-dots-fill card-icon" style="color: #F97316;"></i>
                    <h5 class="feature-title">Konseling Online</h5>
                    <p class="aes-text">Akses chat simulasi aman dan nyaman untuk berbagi pikiran dengan 'konselor' kapan saja.</p>
                </div>
            </a>
        </div>

    </div>
</div>


<?php include __DIR__ . '/_footer.php'; ?>