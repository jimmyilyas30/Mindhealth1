<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
if(empty($_SESSION['user'])) header('Location: ../auth/login.php');

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $rating = (int)$_POST['rating'];
    $saran = trim($_POST['saran']);
    $stmt = $pdo->prepare("INSERT INTO rating (user_id,rating,saran) VALUES (?,?,?)");
    $stmt->execute([$_SESSION['user'],$rating,$saran]);
    $msg = "Terima kasih atas ratingnya!";
}

include __DIR__ . '/_header.php';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Rating - MentalHealth</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h3>Rate This App</h3>
  <?php if(!empty($msg)): ?><div class="alert alert-success"><?=$msg?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3">
      <label>Rating (1-5)</label>
      <select name="rating" class="form-select">
        <option>5</option><option>4</option><option>3</option><option>2</option><option>1</option>
      </select>
    </div>
    <div class="mb-3">
      <label>Saran</label>
      <textarea name="saran" class="form-control" rows="3"></textarea>
    </div>
    <button class="btn btn-primary">Kirim</button>
  </form>
</div>
</body>
</html>
