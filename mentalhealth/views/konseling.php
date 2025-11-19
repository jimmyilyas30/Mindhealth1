<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
if(empty($_SESSION['user'])) header('Location: ../auth/login.php');

$user_id = $_SESSION['user'];

// simpan pesan jika POST
if($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['pesan'])) {
    $pesan = trim($_POST['pesan']);
    // Pastikan user_id juga disimpan di database jika diperlukan untuk logging
    $stmt = $pdo->prepare("INSERT INTO konseling_chat (user_id,pesan,peran) VALUES (?,?,?)");
    $stmt->execute([$user_id,$pesan,'user']);
    header('Location: konseling.php');
    exit;
}

$chats = $pdo->prepare("SELECT * FROM konseling_chat WHERE user_id = ? ORDER BY tanggal ASC");
$chats->execute([$user_id]);
$rows = $chats->fetchAll();

include __DIR__ . '/_header.php';
?>

<style>
/* ============================================================
   ================= CUSTOM STYLE UNTUK CHAT ====================
   ============================================================ */

/* Chat Container Utama (Menggunakan gaya card/screen-box) */
.chat-container {
    max-width: 800px; 
    margin: 40px auto; 
    padding: 30px;
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: 1px solid #eef2ff;
}

/* Kotak Chat History */
.chat-history {
    height: 450px; /* Sedikit lebih tinggi */
    overflow-y: auto;
    border: 1px solid #E0E7FF;
    border-radius: 14px;
    padding: 20px;
    margin-bottom: 25px;
    background-color: #fcfcfc;
}

/* Scrollbar Style (Optional, hanya untuk estetika di Webkit) */
.chat-history::-webkit-scrollbar {
    width: 6px;
}
.chat-history::-webkit-scrollbar-thumb {
    background-color: #C7D2FE; /* Soft purple */
    border-radius: 10px;
}

/* Chat Bubble - User (Menggunakan warna aksen ungu/biru lembut) */
.chat-bubble.user {
    background: #4F46E5; /* Warna utama Anda */
    color: white;
    padding: 12px 18px;
    border-radius: 18px 18px 4px 18px; /* Sudut bawah kiri lebih lancip */
    max-width: 80%;
    word-wrap: break-word;
    font-size: 0.95rem;
    box-shadow: 0 2px 8px rgba(79, 70, 229, 0.3);
}

/* Chat Bubble - Counselor/System (Warna yang lebih netral) */
.chat-bubble.counselor {
    background: #E5E7EB; /* Light Gray/Soft Background */
    color: #1F2937;
    padding: 12px 18px;
    border-radius: 18px 18px 18px 4px; /* Sudut bawah kanan lebih lancip */
    max-width: 80%;
    word-wrap: break-word;
    font-size: 0.95rem;
}

/* Textarea Input */
.form-control {
    border-radius: 12px;
    border-color: #D1D5DB;
    padding: 15px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.form-control:focus {
    border-color: #818CF8;
    box-shadow: 0 0 0 0.25rem rgba(144, 161, 255, 0.25);
}

/* Submit Button (Menggunakan gaya yang sudah Anda miliki) */
.btn-kirim {
    padding: 12px 25px;
    border-radius: 10px;
    background: linear-gradient(90deg, #6D83F2, #4F46E5); 
    border: none;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3);
}
.btn-kirim:hover {
    box-shadow: 0 6px 15px rgba(79, 70, 229, 0.4);
    transform: translateY(-1px);
}

/* Dark Mode Adaptation */
.dark-mode .chat-container {
    background: #1F2937;
    border-color: #374151;
}

.dark-mode .chat-history {
    background-color: #111827;
    border-color: #374151;
}

.dark-mode .chat-bubble.counselor {
    background: #374151 !important;
    color: #e5e7eb;
}

.dark-mode .form-control {
    background: #273445;
    color: #e5e7eb;
    border-color: #4B5563;
}
.dark-mode .form-control:focus {
    box-shadow: 0 0 0 0.25rem rgba(144, 161, 255, 0.4);
}

</style>

<div class="container py-5">
    <div class="chat-container">
        
        <h3 class="screen-title" style="font-size: 1.8rem; color: #4F46E5;">💬 Konseling Online (Chat)</h3>
        <p class="screen-sub" style="margin-bottom: 20px;">Chat ini bersifat simulasi. Anda dapat mengirim pesan, konselor akan merespon manual di DB (untuk demo).</p>

        <div class="chat-history" id="chatHistory">
            <?php if(empty($rows)): ?>
                <div class="text-center text-muted py-5">Belum ada percakapan. Mulai dengan mengirim pesan.</div>
            <?php else: foreach($rows as $r): ?>
                
                <?php if($r['peran'] === 'user'): ?>
                    <div class="d-flex mb-3 justify-content-end">
                        <div class="chat-bubble user">
                            <?=nl2br(htmlspecialchars($r['pesan']))?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="d-flex mb-3 justify-content-start">
                        <div class="chat-bubble counselor">
                            <?=nl2br(htmlspecialchars($r['pesan']))?>
                        </div>
                    </div>
                <?php endif; ?>
                
            <?php endforeach; endif; ?>
        </div>

        <form method="post" class="d-flex align-items-end">
            <textarea name="pesan" class="form-control me-2" rows="3" placeholder="Tulis pesan Anda di sini..." required></textarea>
            <button type="submit" class="btn-kirim">Kirim</button>
        </form>

        <p class="text-muted mt-3" style="font-size: 0.85rem;">
            Catatan: Untuk demo, konselor perlu memasukkan balasan (`peran='konselor'`) secara manual di tabel `konseling_chat`.
        </p>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var chatHistory = document.getElementById('chatHistory');
        // Scroll ke posisi paling bawah saat halaman dimuat
        chatHistory.scrollTop = chatHistory.scrollHeight;
    });
</script>

<?php include __DIR__ . '/_footer.php'; ?>