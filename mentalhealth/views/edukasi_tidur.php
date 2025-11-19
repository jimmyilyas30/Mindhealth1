<?php 
// Asumsi file ini bernama edukasi_tidur.php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
// Anda mungkin ingin menambahkan redirect jika diperlukan
// if(empty($_SESSION['user'])) header('Location: ../auth/login.php'); 
include __DIR__ . '/_header.php';
?>

<div class="container py-4">
    <div class="article-aes">
        
        <h2 class="aes-title" style="text-align: center;">💤 Kualitas Tidur yang Sehat</h2>
        <p class="aes-sub" style="text-align: center;">Cara memperbaiki pola tidur, meningkatkan kualitas tidur, dan membangun Higiene Tidur yang efektif.</p>

        <img src="../assets/img/tidur.png" class="aes-image" alt="Ilustrasi seseorang tidur nyenyak di kamar">

        <div class="aes-box">
            <h4 class="aes-section-title" style="margin-top: 0; color: #6D83F2;"><i class="bi bi-info-circle me-2"></i> Mengapa Tidur Penting?</h4>
            <p class="aes-text" style="font-style: italic; margin-bottom: 0;">
                Tidur yang sehat adalah kunci regenerasi. Kualitas tidur mengacu pada seberapa baik tubuh dan pikiran beristirahat, memengaruhi energi, suasana hati, dan fungsi kognitif.
            </p>
        </div>
        
        <h3 class="aes-section-title">1. Indikator Tidur Berkualitas</h3>
        <div class="divider"></div>

        <ul style="list-style: none; padding-left: 0;">
            <li class="mb-3">
                <h5 style="color: #4F46E5;"><i class="bi bi-clock-history me-2"></i> Durasi yang Cukup</h5>
                <p class="aes-text" style="margin-bottom: 0;">Rata-rata orang dewasa membutuhkan 7–9 jam tidur per malam.</p>
            </li>
            <li class="mb-3">
                <h5 style="color: #4F46E5;"><i class="bi bi-fast-forward-fill me-2"></i> Latensi Tidur Cepat</h5>
                <p class="aes-text" style="margin-bottom: 0;">Mampu tertidur dengan mudah, idealnya dalam 15–20 menit setelah berbaring.</p>
            </li>
            <li class="mb-3">
                <h5 style="color: #4F46E5;"><i class="bi bi-sun-fill me-2"></i> Kualitas Bangun Tidur</h5>
                <p class="aes-text" style="margin-bottom: 0;">Bangun di pagi hari dengan perasaan segar dan bertenaga, bukan merasa lelah.</p>
            </li>
        </ul>


        <h3 class="aes-section-title">2. Membangun Higiene Tidur (Sleep Hygiene)</h3>
        <div class="divider"></div>

        <div class="aes-box" style="border-left: 5px solid #10B981;">
            <h4 class="aes-section-title" style="margin-top: 0; color: #10B981;"><i class="bi bi-calendar-check me-2"></i> Konsistensi Waktu Tidur</h4>
            <p class="aes-text" style="margin-bottom: 0;">
                Tidur dan bangun pada jam yang sama setiap hari, bahkan di akhir pekan. Ini membantu mengatur jam biologis (ritme sirkadian) Anda.
            </p>
        </div>

        <div class="aes-box" style="border-left: 5px solid #F59E0B;">
            <h4 class="aes-section-title" style="margin-top: 0; color: #F59E0B;"><i class="bi bi-lightbulb-off-fill me-2"></i> Atur Kamar Tidur & Cahaya</h4>
            <p class="aes-text" style="margin-bottom: 0;">
                Pastikan kamar tenang, gelap, dan sejuk. Cahaya biru dari gadget (ponsel, tablet) harus dihindari minimal 30 menit sebelum waktu tidur.
            </p>
        </div>
        
        <div class="aes-box" style="border-left: 5px solid #EF4444;">
            <h4 class="aes-section-title" style="margin-top: 0; color: #EF4444;"><i class="bi bi-cup-hot-fill me-2"></i> Batasi Stimulan</h4>
            <p class="aes-text" style="margin-bottom: 0;">
                Hindari kafein, gula berlebihan, dan alkohol menjelang malam hari. Stimulan ini dapat mengganggu kemampuan Anda untuk memasuki tidur nyenyak (fase REM).
            </p>
        </div>

        <h3 class="aes-section-title">3. Rutinitas Malam yang Meredakan</h3>
        <div class="divider"></div>

        <p class="aes-text">
            Kembangkan rutinitas yang menenangkan 30-60 menit sebelum tidur, seperti:
        </p>

        <ul style="list-style: none; padding-left: 0;">
            <li class="mb-2"><p class="aes-text"><i class="bi bi-journal-text me-2" style="color: #8b5cf6;"></i> Journaling/Menulis Jurnal: Tuangkan pikiran yang mengganggu di kertas.</p></li>
            <li class="mb-2"><p class="aes-text"><i class="bi bi-water me-2" style="color: #8b5cf6;"></i> Mandi Air Hangat: Mandi dapat menurunkan suhu inti tubuh, memicu rasa kantuk.</p></li>
            <li class="mb-2"><p class="aes-text"><i class="bi bi-book-half me-2" style="color: #8b5cf6;"></i> Membaca Buku Fisik: Pilih buku yang ringan, hindari buku yang terlalu merangsang pikiran.</p></li>
        </ul>

        <a href="edukasi.php" class="back-aes" style="display: block; text-align: center;">← Kembali ke Halaman Utama Edukasi</a>

    </div>
</div>

<?php include __DIR__ . '/_footer.php'; ?>