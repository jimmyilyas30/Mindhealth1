<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
if(empty($_SESSION['user'])) header('Location: ../auth/login.php');

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: skrining_tidur.php');
    exit;
}

$user_id = $_SESSION['user'];
$kategori = $_POST['kategori'] ?? 'tidur';

// ambil jawaban (asumsi 3 pertanyaan)
$q1 = isset($_POST['q1']) ? (int)$_POST['q1'] : 0;
$q2 = isset($_POST['q2']) ? (int)$_POST['q2'] : 0;
$q3 = isset($_POST['q3']) ? (int)$_POST['q3'] : 0;

$nilai = $q1 + $q2 + $q3; // skala 0-9

// kategorisasi (contoh sederhana)
if ($nilai <= 2) $tingkat = 'Normal';
elseif ($nilai <= 4) $tingkat = 'Ringan';
elseif ($nilai <= 6) $tingkat = 'Sedang';
else $tingkat = 'Berat';

$hasil_text = "Skor: $nilai. Kategori: $tingkat.";

// simpan ke DB
$stmt = $pdo->prepare("INSERT INTO skrining (user_id,kategori,nilai,tingkat,hasil) VALUES (?,?,?,?,?)");
$stmt->execute([$user_id,$kategori,$nilai,$tingkat,$hasil_text]);
$riwayat_id = $pdo->lastInsertId();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Hasil Skrining</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/_header.php'; ?>
<div class="container py-4">
  <h3>Hasil Skrining</h3>
  <div class="card">
    <div class="card-body">
      <p><strong>Kategori:</strong> <?=htmlspecialchars($kategori)?></p>
      <p><strong>Nilai:</strong> <?=$nilai?></p>
      <p><strong>Tingkat:</strong> <?=$tingkat?></p>
      <p><strong>Saran otomatis:</strong></p>
      <ul>
        <?php if($tingkat === 'Normal'): ?>
          <li>Terus jaga pola tidur & keseimbangan aktivitas.</li>
        <?php elseif($tingkat === 'Ringan'): ?>
          <li>Coba praktik relaksasi, atur tidur, dan pantau selama 2 minggu.</li>
        <?php elseif($tingkat === 'Sedang'): ?>
          <li>Pertimbangkan konseling online pada fitur Konseling.</li>
        <?php else: ?>
          <li>Segera hubungi tenaga profesional kesehatan mental.</li>
        <?php endif; ?>
      </ul>
      <a href="home.php" class="btn btn-secondary">Kembali ke Home</a>
      <a href="konseling.php" class="btn btn-primary">Mulai Konseling</a>
    </div>
  </div>
</div>
</body>
</html>
