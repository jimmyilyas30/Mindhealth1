<?php 
// Asumsi file ini bernama edukasi_emosi.php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
// if(empty($_SESSION['user'])) header('Location: ../auth/login.php'); 
include __DIR__ . '/_header.php';
?>

<div class="container py-4">
    <div class="article-aes">
        
        <h2 class="aes-title" style="text-align: center;">🧡 Kesehatan Emosional</h2>
        <p class="aes-sub" style="text-align: center;">Memahami emosi, mengelola stres emosional, dan membentuk pola emosi yang lebih stabil.</p>

        <img src="../assets/img/emosi.png" class="aes-image" alt="Ilustrasi mengelola emosi">

        <div class="aes-box">
            <h4 class="aes-section-title" style="margin-top: 0; color: #6D83F2;"><i class="bi bi-person-lines-fill me-2"></i> Definisi Kesehatan Emosional</h4>
            <p class="aes-text" style="font-style: italic; margin-bottom: 0;">
                Kesehatan emosional adalah kemampuan mengenali, memahami, dan mengelola emosi dengan cara yang sehat. Ini memengaruhi kualitas hubungan, pengambilan keputusan, dan kesejahteraan mental secara keseluruhan.
            </p>
        </div>
        
        <h3 class="aes-section-title">1. Indikator Emosi yang Sehat</h3>
        <div class="divider"></div>

        <ul style="list-style: none; padding-left: 0;">
            <li class="mb-3">
                <h5 style="color: #4F46E5;"><i class="bi bi-chat-text-fill me-2"></i> Ekspresi Tepat</h5>
                <p class="aes-text" style="margin-bottom: 0;">Mampu mengungkapkan perasaan dengan jujur dan pada waktu yang sesuai.</p>
            </li>
            <li class="mb-3">
                <h5 style="color: #4F46E5;"><i class="bi bi-arrow-repeat me-2"></i> Resiliensi Cepat</h5>
                <p class="aes-text" style="margin-bottom: 0;">Cepat kembali tenang dan pulih setelah mengalami kemarahan, kesedihan, atau kecemasan.</p>
            </li>
            <li class="mb-3">
                <h5 style="color: #4F46E5;"><i class="bi bi-person-heart me-2"></i> Empati dan Hubungan Baik</h5>
                <p class="aes-text" style="margin-bottom: 0;">Dapat memahami emosi orang lain dan memiliki kemampuan menjalin hubungan yang stabil.</p>
            </li>
        </ul>


        <h3 class="aes-section-title">2. Cara Praktis Mengelola Emosi</h3>
        <div class="divider"></div>

        <div class="aes-box" style="border-left: 5px solid #10B981;">
            <h4 class="aes-section-title" style="margin-top: 0; color: #10B981;"><i class="bi bi-infinity me-2"></i> Latih Kesadaran Diri (Mindfulness)</h4>
            <p class="aes-text" style="margin-bottom: 0;">
                Fokus pada saat ini tanpa menghakimi perasaan yang muncul. Kenali emosi Anda saat itu juga, daripada menekannya.
            </p>
        </div>

        <div class="aes-box" style="border-left: 5px solid #F59E0B;">
            <h4 class="aes-section-title" style="margin-top: 0; color: #F59E0B;"><i class="bi bi-journal-text me-2"></i> Tulis Perasaan (Journaling)</h4>
            <p class="aes-text" style="margin-bottom: 0;">
                Tuliskan hal-hal yang mengganggu atau emosi intens yang Anda rasakan. Ini membantu memproses emosi dan melihat pola pemicu.
            </p>
        </div>
        
        <div class="aes-box" style="border-left: 5px solid #EF4444;">
            <h4 class="aes-section-title" style="margin-top: 0; color: #EF4444;"><i class="bi bi-people-fill me-2"></i> Jalin Hubungan Positif</h4>
            <p class="aes-text" style="margin-bottom: 0;">
                Jaga hubungan baik dengan keluarga atau teman. Berbagi cerita dengan orang terpercaya dapat meringankan beban emosional.
            </p>
        </div>

        <h3 class="aes-section-title">3. Pembentukan Pola Pikir</h3>
        <div class="divider"></div>

        <p class="aes-text">
            Kembangkan pola pikir berikut untuk membangun stabilitas emosi yang lebih baik:
        </p>

        <ul style="list-style: none; padding-left: 0;">
            <li class="mb-2"><p class="aes-text"><i class="bi bi-hand-thumbs-up me-2" style="color: #8b5cf6;"></i> Self-Compassion: Perlakukan diri Anda dengan kebaikan dan pengertian, terutama saat sedang kesulitan.</p></li>
            <li class="mb-2"><p class="aes-text"><i class="bi bi-brightness-high me-2" style="color: #8b5cf6;"></i> Latihan Bersyukur: Fokus pada hal-hal positif untuk mengurangi fokus pada masalah emosional.</p></li>
            <li class="mb-2"><p class="aes-text"><i class="bi bi-battery-full me-2" style="color: #8b5cf6;"></i> Isi Ulang Energi: Jangan abaikan kebutuhan untuk istirahat, hobi, atau waktu sendirian.</p></li>
        </ul>

        <a href="edukasi.php" class="back-aes" style="display: block; text-align: center;">← Kembali ke Halaman Utama Edukasi</a>

    </div>
</div>

<?php include '_footer.php'; ?>