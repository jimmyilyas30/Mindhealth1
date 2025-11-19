<?php 
// Sertakan header dan pastikan CSS kustom.css terhubung di sana
include '_header.php'; 

// Cek apakah data sudah dikirim melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Inisialisasi skor total
    $total_score = 0;
    
    // 1. Ambil dan jumlahkan skor dari Q1 sampai Q10
    // Gunakan (int) untuk memastikan nilai yang diterima adalah angka
    for ($i = 1; $i <= 10; $i++) {
        $q_name = "q" . $i;
        if (isset($_POST[$q_name])) {
            $total_score += (int)$_POST[$q_name];
        }
    }

    // 2. Tentukan kategori Kualitas Tidur
    
    // Berdasarkan skala 1-4, skor minimum = 10, skor maksimum = 40.
    // Kita gunakan skala sederhana untuk menentukan kategori:
    
    $kategori = "";
    $deskripsi = "";

    if ($total_score <= 14) {
        $kategori = "Sangat Baik";
        $deskripsi = "Anda memiliki kualitas tidur yang sangat baik dan tidak menunjukkan adanya gangguan signifikan. Pertahankan pola tidur sehat ini!";
        $warna_hasil = "#059669"; // Green
    } elseif ($total_score <= 22) {
        $kategori = "Cukup Baik";
        $deskripsi = "Kualitas tidur Anda tergolong cukup baik. Ada beberapa faktor kecil yang perlu diperhatikan untuk meningkatkan istirahat Anda.";
        $warna_hasil = "#F59E0B"; // Yellow/Amber
    } elseif ($total_score <= 30) {
        $kategori = "Perlu Perhatian";
        $deskripsi = "Kualitas tidur Anda memerlukan perhatian lebih lanjut. Anda mungkin mengalami gangguan tidur sedang. Pertimbangkan untuk memperbaiki rutinitas tidur Anda (Sleep Hygiene).";
        $warna_hasil = "#EF4444"; // Red
    } else { // > 30
        $kategori = "Gangguan Signifikan";
        $deskripsi = "Hasil skrining menunjukkan adanya gangguan tidur yang signifikan. Disarankan untuk berkonsultasi dengan profesional kesehatan atau melakukan perubahan drastis pada kebiasaan tidur Anda.";
        $warna_hasil = "#991B1B"; // Dark Red
    }
    
?>

<div class="container py-5">
    <div class="article-aes">
        <h1 class="aes-title" style="text-align: center;">Hasil Evaluasi Kualitas Tidur</h1>
        <p class="aes-sub" style="text-align: center;">Berdasarkan jawaban Anda, berikut adalah hasil skor dan rekomendasi.</p>

        <div class="aes-box" style="text-align: center; background: <?php echo $warna_hasil; ?>15; border-left-color: <?php echo $warna_hasil; ?>;">
            <p style="font-size: 1.2rem; font-weight: 600; color: <?php echo $warna_hasil; ?>; margin-bottom: 5px;">Skor Total Anda:</p>
            <h2 style="font-size: 3rem; color: <?php echo $warna_hasil; ?>; margin-bottom: 10px;"><?php echo $total_score; ?>/40</h2>
            <p style="font-size: 1.5rem; font-weight: 800; color: <?php echo $warna_hasil; ?>;">KATEGORI: <?php echo strtoupper($kategori); ?></p>
        </div>

        <h2 class="aes-section-title">📝 Interpretasi Hasil</h2>
        <div class="divider"></div>
        <p class="aes-text"><?php echo $deskripsi; ?></p>
        
        <h2 class="aes-section-title">💡 Rekomendasi Utama</h2>
        <div class="divider"></div>
        <ul class="aes-text" style="padding-left: 25px;">
            <li>**Jaga Konsistensi Waktu Tidur:** Tidur dan bangun pada waktu yang sama setiap hari, bahkan di akhir pekan.</li>
            <li>**Batasi Cahaya Biru:** Hindari penggunaan gadget (HP, laptop) setidaknya 30–60 menit sebelum tidur.</li>
            <li>**Ciptakan Lingkungan Tidur Ideal:** Pastikan kamar gelap, tenang, dan bersuhu sejuk.</li>
            <li>**Batasi Stimulan:** Hindari kafein dan minuman beralkohol menjelang waktu tidur.</li>
        </ul>
        
        <a href="skrining_tidur.php" class="back-aes">← Ulangi Skrining</a>

    </div>
</div>

<?php 
} else {
    // Jika diakses tanpa submit form
    echo "<div class='container py-5'><div class='article-aes'><p class='aes-text'>Akses tidak valid. Silakan isi form skrining terlebih dahulu.</p><a href='skrining_tidur.php' class='back-aes'>Kembali ke Skrining</a></div></div>";
}
include '_footer.php'; 
?>