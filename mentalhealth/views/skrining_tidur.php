<?php include '_header.php'; ?>
<style>
/* ============================================================
   ================= CUSTOM STYLE UNTUK SKRINING =================
   ============================================================ */

/* Kita pakai styling AES-ARTICLE/screen-box sebagai basis */
.screen-box {
    max-width: 850px; /* Sedikit lebih lebar */
    margin: 40px auto; /* Margin atas bawah */
    padding: 50px 40px;
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.1);
    border: 1px solid #eef2ff;
}

.screen-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: #4F46E5; /* Warna ungu utama */
    text-align: left;
    margin-bottom: 5px;
    letter-spacing: -1px;
}

.screen-sub {
    color: #6B7280;
    text-align: left;
    font-size: 1.1rem;
    margin-bottom: 30px;
}

.question-item {
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 18px;
    background: #f8faff; /* Light background for separation */
    border: 1px solid #E0E7FF;
    transition: all 0.2s ease;
}

.question-item:hover {
    box-shadow: 0 2px 10px rgba(79, 70, 229, 0.1);
    border-color: #A5B4FC;
}

.question {
    font-size: 1.1rem;
    font-weight: 700;
    color: #1F2937;
    margin-bottom: 15px;
    display: block;
}

/* Custom Radio Buttons (Mirip dengan aes-box/card style) */
.radio-options {
    display: flex;
    flex-wrap: wrap; /* Agar opsi bisa sejajar jika lebar */
    gap: 10px;
}

.radio-label {
    flex-grow: 1; /* Agar label mengisi ruang yang tersedia */
    display: flex;
    align-items: center;
    padding: 12px 18px;
    border: 2px solid #D1D5DB;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s ease-in-out;
    background: white;
}

.radio-label:hover {
    border-color: #818CF8; /* Soft blue hover */
    background-color: #F8FAFF;
}

input[type="radio"]:checked + .radio-text {
    font-weight: 600;
    color: #4F46E5;
}

input[type="radio"] {
    /* Menggunakan styling default agar lebih konsisten, atau buat custom */
    margin-right: 10px;
    accent-color: #4F46E5; /* Mengubah warna default radio */
    transform: scale(1.1);
}

.radio-label input[type="radio"]:checked {
    border-color: #4F46E5;
}

/* Submit Button Override (Menggunakan style dari custom.css) */
.btn-submit {
    width: 100%;
    padding: 18px;
    border-radius: 14px;
    background: linear-gradient(90deg, #6D83F2, #4F46E5); /* Gradient lebih menarik */
    border: none;
    color: white;
    font-size: 1.15rem;
    font-weight: 700;
    margin-top: 35px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 6px 15px rgba(79, 70, 229, 0.4);
}

.btn-submit:hover {
    background: linear-gradient(90deg, #4F46E5, #3B82F6);
    box-shadow: 0 8px 20px rgba(79, 70, 229, 0.5);
    transform: translateY(-2px);
}

/* Dark Mode Adaptation for Skrining Box */
.dark-mode .screen-box {
    background: #1F2937 !important;
    box-shadow: 0 12px 30px rgba(0,0,0,0.4);
    border-color: #374151;
}

.dark-mode .question-item {
    background: #273445 !important;
    border-color: #374151;
}

.dark-mode .radio-label {
    background: #374151 !important;
    border-color: #4B5563;
}
.dark-mode .radio-label:hover {
    border-color: #A5B4FC;
    background-color: #3F4A5A !important;
}
</style>

<div class="container py-5">
    <div class="screen-box">

        <h1 class="screen-title">Evaluasi Indeks Kualitas Tidur</h1>
        <p class="screen-sub">Lengkapi 10 poin pertanyaan di bawah untuk mendapatkan skor dan hasil evaluasi kualitas tidur Anda.</p>
        
        <hr style="margin-bottom: 30px; border-top: 1px solid #E5E7EB;">

        <form action="proses_skrining_tidur.php" method="POST">

            <div class="question-item">
                <label class="question">1. Berapa jam rata-rata Anda tidur efektif setiap malam?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q1" value="1" required>
                        <span class="radio-text">Lebih dari 8 jam</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q1" value="2">
                        <span class="radio-text">7–8 jam</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q1" value="3">
                        <span class="radio-text">6–7 jam</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q1" value="4">
                        <span class="radio-text">Kurang dari 6 jam</span>
                    </label>
                </div>
            </div>

            <div class="question-item">
                <label class="question">2. Berapa lama waktu yang Anda butuhkan untuk tertidur sejak berbaring?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q2" value="1" required>
                        <span class="radio-text">Kurang dari 15 menit</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q2" value="2">
                        <span class="radio-text">15–30 menit</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q2" value="3">
                        <span class="radio-text">30–60 menit</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q2" value="4">
                        <span class="radio-text">Lebih dari 60 menit</span>
                    </label>
                </div>
            </div>

            <div class="question-item">
                <label class="question">3. Seberapa sering Anda terbangun di malam hari dan sulit tidur kembali?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q3" value="1" required>
                        <span class="radio-text">Tidak pernah</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q3" value="2">
                        <span class="radio-text">1–2 kali seminggu</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q3" value="3">
                        <span class="radio-text">3–4 kali seminggu</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q3" value="4">
                        <span class="radio-text">Hampir setiap hari</span>
                    </label>
                </div>
            </div>

            <div class="question-item">
                <label class="question">4. Secara keseluruhan, bagaimana Anda menilai kualitas tidur Anda selama sebulan terakhir?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q4" value="1" required>
                        <span class="radio-text">Sangat baik</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q4" value="2">
                        <span class="radio-text">Cukup baik</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q4" value="3">
                        <span class="radio-text">Cukup buruk</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q4" value="4">
                        <span class="radio-text">Sangat buruk</span>
                    </label>
                </div>
            </div>
            
            <div class="question-item">
                <label class="question">5. Seberapa sering Anda terganggu saat tidur karena nyeri, rasa panas, atau rasa dingin?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q5" value="1" required>
                        <span class="radio-text">Tidak pernah</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q5" value="2">
                        <span class="radio-text">Kurang dari 1 kali seminggu</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q5" value="3">
                        <span class="radio-text">1–2 kali seminggu</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q5" value="4">
                        <span class="radio-text">3 kali seminggu atau lebih</span>
                    </label>
                </div>
            </div>

            <div class="question-item">
                <label class="question">6. Seberapa sering Anda menggunakan HP/gadget di tempat tidur dalam 30 menit sebelum tidur?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q6" value="1" required>
                        <span class="radio-text">Tidak pernah</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q6" value="2">
                        <span class="radio-text">Jarang (1–2 kali seminggu)</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q6" value="3">
                        <span class="radio-text">Sering (3–4 kali seminggu)</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q6" value="4">
                        <span class="radio-text">Hampir setiap hari</span>
                    </label>
                </div>
            </div>

            <div class="question-item">
                <label class="question">7. Seberapa sering Anda terganggu oleh mimpi buruk atau perasaan sangat gelisah saat tidur?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q7" value="1" required>
                        <span class="radio-text">Tidak pernah</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q7" value="2">
                        <span class="radio-text">Kurang dari 1 kali seminggu</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q7" value="3">
                        <span class="radio-text">1–2 kali seminggu</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q7" value="4">
                        <span class="radio-text">3 kali seminggu atau lebih</span>
                    </label>
                </div>
            </div>

            <div class="question-item">
                <label class="question">8. Seberapa sering Anda mengonsumsi obat tidur (termasuk herbal) untuk membantu tidur?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q8" value="1" required>
                        <span class="radio-text">Tidak pernah</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q8" value="2">
                        <span class="radio-text">Kurang dari 1 kali seminggu</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q8" value="3">
                        <span class="radio-text">1–2 kali seminggu</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q8" value="4">
                        <span class="radio-text">3 kali seminggu atau lebih</span>
                    </label>
                </div>
            </div>

            <div class="question-item">
                <label class="question">9. Seberapa sering Anda merasa mengantuk berlebihan atau kesulitan konsentrasi di siang hari?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q9" value="1" required>
                        <span class="radio-text">Tidak pernah</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q9" value="2">
                        <span class="radio-text">Kurang dari 1 kali seminggu</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q9" value="3">
                        <span class="radio-text">1–2 kali seminggu</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q9" value="4">
                        <span class="radio-text">3 kali seminggu atau lebih</span>
                    </label>
                </div>
            </div>

            <div class="question-item">
                <label class="question">10. Saat bangun tidur di pagi hari, apakah Anda merasa segar dan berenergi?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q10" value="1" required>
                        <span class="radio-text">Selalu/Sangat sering</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q10" value="2">
                        <span class="radio-text">Sering</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q10" value="3">
                        <span class="radio-text">Jarang/Kadang-kadang</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q10" value="4">
                        <span class="radio-text">Tidak sama sekali</span>
                    </label>
                </div>
            </div>


            <button type="submit" class="btn-submit">Dapatkan Hasil Kualitas Tidur Anda</button>
        </form>
    </div>
</div>

<?php include '_footer.php'; ?>