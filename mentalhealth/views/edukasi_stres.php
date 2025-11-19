<?php 
session_start();
require_once __DIR__ . '/../config/koneksi.php';
if(empty($_SESSION['user'])) header('Location: ../auth/login.php');

// Pastikan _header.php sudah meload custom.css
include __DIR__ . '/_header.php';
?>

<div class="container py-4">
    <div class="article-aes">
        
        <h2 class="aes-title" style="text-align: center;">😌 Panduan Manajemen Stres</h2>
        <p class="aes-sub" style="text-align: center;">Langkah sederhana untuk meredakan tekanan dan membangun ketahanan diri.</p>

        <img src="../assets/img/stres.png" class="aes-image" alt="Ilustrasi seseorang sedang rileks atau meditasi">
        
        <div class="aes-box">
            <h4 class="aes-section-title" style="margin-top: 0; color: #6D83F2;">Apa itu Stres?</h4>
            <p class="aes-text" style="font-style: italic; font-size: 1rem;">
                Stres adalah respons alami tubuh terhadap tuntutan. Tujuan manajemen stres adalah mengubah cara kita bereaksi terhadap pemicu dan membangun ketahanan diri (resiliensi).
            </p>
        </div>

        <h3 class="aes-section-title">1. Respon Cepat Saat Stres Akut</h3>
        <div class="divider"></div> <ul style="list-style: none; padding-left: 0;">
            <li class="mb-4">
                <h5 style="color: #4F46E5;"><i class="bi bi-lungs-fill me-2"></i> Pernapasan Dalam (Diafragma)</h5>
                <p class="aes-text" style="margin-bottom: 0;">
                    Teknik 4-4-6. Tarik napas perlahan melalui hidung (4 detik). Tahan (4 detik). Hembuskan 6 detik. Ini menenangkan sistem saraf Anda secara instan.
                </p>
            </li>
            <li class="mb-4">
                <h5 style="color: #4F46E5;"><i class="bi bi-geo-alt-fill me-2"></i> Teknik Grounding 5-4-3-2-1</h5>
                <p class="aes-text" style="margin-bottom: 0;">
                    Gunakan lima indra Anda untuk mengalihkan fokus dari pikiran yang memusingkan ke realitas sekitar, membantu Anda kembali ke 'saat ini'.
                </p>
            </li>
        </ul>


        <h3 class="aes-section-title">2. Strategi Jangka Panjang</h3>
        <div class="divider"></div>

        <div class="aes-box" style="border-left-color: #10B981;">
            <h4 class="aes-section-title" style="margin-top: 0; color: #10B981;"><i class="bi bi-exclamation-octagon-fill me-2"></i> Tetapkan Batasan & Prioritas</h4>
            <p class="aes-text" style="margin-bottom: 0;">
                Belajar untuk berkata 'Tidak' pada permintaan yang berlebihan. Ini adalah langkah penting untuk mencegah burnout dan melindungi energi Anda.
            </p>
        </div>

        <div class="aes-box" style="border-left-color: #F59E0B;">
            <h4 class="aes-section-title" style="margin-top: 0; color: #F59E0B;"><i class="bi bi-bicycle-fill me-2"></i> Gerakkan Tubuh Anda</h4>
            <p class="aes-text" style="margin-bottom: 0;">
                Aktivitas fisik ringan (seperti berjalan kaki 15 menit atau peregangan) membantu melepaskan ketegangan otot dan meningkatkan suasana hati secara alami.
            </p>
        </div>

        <div class="aes-box" style="border-left-color: #EF4444;">
            <h4 class="aes-section-title" style="margin-top: 0; color: #EF4444;"><i class="bi bi-person-heart me-2"></i> Cari Jaringan Dukungan</h4>
            <p class="aes-text" style="margin-bottom: 0;">
                Jangan memendam masalah. Berbicara dengan orang terpercaya (teman, keluarga, atau konselor) dapat meringankan beban emosional.
            </p>
        </div>
        
        <a href="edukasi.php" class="back-aes" style="display: block; text-align: center;">← Kembali ke Halaman Utama Edukasi</a>
    </div>
</div>

<?php include __DIR__ . '/_footer.php'; ?>