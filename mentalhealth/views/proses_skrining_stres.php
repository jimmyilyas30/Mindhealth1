<?php 
session_start();
// Pastikan jalur ini benar untuk koneksi database Anda
require_once __DIR__ . '/../config/koneksi.php'; 

// Redirect jika user belum login
if(empty($_SESSION['user'])) header('Location: ../auth/login.php');

// Pastikan jalur ini benar untuk _header.php dan _footer.php
include __DIR__ . '/_header.php'; 

// Cek apakah data sudah dikirim melalui metode POST dan kategorinya stres
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['kategori']) && $_POST['kategori'] == 'stres') {
    
    // Inisialisasi skor total
    $total_score = 0;
    
    // 1. Ambil dan jumlahkan skor dari Q1 sampai Q10 (Skor 0-3 per pertanyaan)
    for ($i = 1; $i <= 10; $i++) {
        $q_name = "q" . $i;
        if (isset($_POST[$q_name])) {
            $total_score += (int)$_POST[$q_name];
        }
    }
    
    // Skor Total Maksimum = 30
    
    // 2. Tentukan Kategori Tingkat Stres (Skala DASS-21 yang dimodifikasi)
    $kategori = "";
    $deskripsi = "";
    $warna_hasil = "";

    if ($total_score <= 6) {
        $kategori = "Minimal/Normal";
        $deskripsi = "Tingkat stres Anda berada dalam batas normal. Anda efektif dalam mengelola tekanan sehari-hari. Pertahankan gaya hidup seimbang.";
        $warna_hasil = "#059669"; // Green
    } elseif ($total_score <= 12) {
        $kategori = "Ringan";
        $deskripsi = "Anda mengalami tingkat stres ringan. Sebagian besar gejala yang Anda rasakan masih mudah dikelola, tetapi perlu diperhatikan agar tidak meningkat.";
        $warna_hasil = "#F59E0B"; // Yellow/Amber
    } elseif ($total_score <= 18) {
        $kategori = "Sedang";
        $deskripsi = "Tingkat stres Anda berada di kategori sedang. Gejala mulai mengganggu aktivitas harian Anda. Disarankan untuk memprioritaskan manajemen waktu dan teknik relaksasi.";
        $warna_hasil = "#F97316"; // Orange
    } elseif ($total_score <= 24) {
        $kategori = "Berat";
        $deskripsi = "Tingkat stres Anda berat. Gejala-gejala tersebut sangat mengganggu fungsi harian Anda. Anda perlu segera mengambil langkah serius untuk mengurangi sumber stres.";
        $warna_hasil = "#DC2626"; // Red
    } else { // > 24
        $kategori = "Sangat Berat";
        $deskripsi = "Tingkat stres Anda sangat berat dan mungkin memerlukan intervensi profesional. Mohon segera berkonsultasi dengan psikolog atau profesional kesehatan mental.";
        $warna_hasil = "#991B1B"; // Dark Red
    }
    
?>

<div class="container py-5">
    <div class="article-aes">
        <h1 class="aes-title" style="text-align: center;">Hasil Skrining Tingkat Stres</h1>
        <p class="aes-sub" style="text-align: center;">Evaluasi ini berdasarkan perasaan Anda selama 2 minggu terakhir.</p>

        <div class="aes-box" style="text-align: center; background: <?php echo $warna_hasil; ?>15; border-left-color: <?php echo $warna_hasil; ?>;">
            <p style="font-size: 1.2rem; font-weight: 600; color: <?php echo $warna_hasil; ?>; margin-bottom: 5px;">Skor Total Anda:</p>
            <h2 style="font-size: 3rem; color: <?php echo $warna_hasil; ?>; margin-bottom: 10px;"><?php echo $total_score; ?>/30</h2>
            <p style="font-size: 1.5rem; font-weight: 800; color: <?php echo $warna_hasil; ?>;">KATEGORI: <?php echo strtoupper($kategori); ?></p>
        </div>

        <h2 class="aes-section-title">📝 Interpretasi dan Rekomendasi</h2>
        <div class="divider"></div>
        <p class="aes-text"><?php echo $deskripsi; ?></p>
        
        <h2 class="aes-section-title">💡 Tindakan yang Dapat Dilakukan</h2>
        <div class="divider"></div>
        <ul class="aes-text" style="padding-left: 25px;">
            <li>**Teknik Pernapasan:** Lakukan pernapasan diafragma saat Anda merasa tegang.</li>
            <li>**Batasi Pemicu Stres Digital:** Kurangi waktu di media sosial dan berita yang memicu kecemasan.</li>
            <li>**Olahraga Teratur:** Aktivitas fisik ringan seperti jalan kaki membantu melepaskan ketegangan.</li>
            <li>**Prioritas:** Buat daftar tugas, pilah mana yang mendesak, dan delegasikan jika memungkinkan.</li>
            <li>**Mindfulness:** Sisihkan 10-15 menit sehari untuk meditasi atau sekadar menikmati waktu tenang.</li>
        </ul>
        
        <?php if ($total_score > 24): ?>
        <div class="aes-box" style="background: #EEDDFF; border-left-color: #8B5CF6;">
             <p class="aes-section-title" style="margin-top: 0; color: #8B5CF6;">Penting!</p>
             <p class="aes-text" style="margin-bottom: 0;">Mengingat skor Anda yang tinggi, kami sangat menyarankan Anda untuk mencari dukungan dari profesional kesehatan mental.</p>
        </div>
        <?php endif; ?>
        
        <a href="skrining_stres.php" class="back-aes">← Ulangi Skrining Stres</a>
        <br>
        <a href="skrining_tidur.php" class="back-aes" style="margin-left: 15px;">← Kembali ke Skrining Tidur</a>

    </div>
</div>

<?php 
} else {
    // Jika diakses tanpa submit form (langsung melalui URL)
    echo "<div class='container py-5'><div class='article-aes'><p class='aes-text'>Akses tidak valid. Silakan isi form skrining terlebih dahulu.</p><a href='skrining_stres.php' class='back-aes'>Kembali ke Skrining Stres</a></div></div>";
}
include __DIR__ . '/_footer.php'; 
?>