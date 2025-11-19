<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
// Redirect jika user belum login
if(empty($_SESSION['user'])) header('Location: ../auth/login.php');

include __DIR__ . '/_header.php';
?>

<style>
/* Style box utama */
.screen-box {
    max-width: 850px; 
    margin: 40px auto; 
    padding: 50px 40px;
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.1);
    border: 1px solid #eef2ff;
}

/* Style judul dan sub */
.screen-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: #4F46E5; 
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

/* Style setiap item pertanyaan */
.question-item {
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 18px;
    background: #f8faff; 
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

/* Custom Radio Buttons */
.radio-options {
    display: flex;
    flex-wrap: wrap; 
    gap: 10px;
}

.radio-label {
    flex-grow: 1; 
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
    border-color: #818CF8;
    background-color: #F8FAFF;
}

input[type="radio"]:checked + .radio-text {
    font-weight: 600;
    color: #4F46E5;
}

input[type="radio"] {
    margin-right: 10px;
    accent-color: #4F46E5; 
    transform: scale(1.1);
}

/* Submit Button Override */
.btn-submit {
    width: 100%;
    padding: 18px;
    border-radius: 14px;
    background: linear-gradient(90deg, #6D83F2, #4F46E5);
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

/* Dark Mode Adaptation */
.dark-mode .screen-box { background: #1F2937 !important; border-color: #374151; }
.dark-mode .question-item { background: #273445 !important; border-color: #374151; }
.dark-mode .radio-label { background: #374151 !important; border-color: #4B5563; }
.dark-mode .radio-label:hover { border-color: #A5B4FC; background-color: #3F4A5A !important; }

</style>

<div class="container py-5">
    <div class="screen-box">

        <h1 class="screen-title">Skrining Tingkat Stres</h1>
        <p class="screen-sub">Pilih jawaban yang paling tepat mewakili perasaan dan kondisi Anda **selama 2 minggu terakhir**.</p>
        
        <hr style="margin-bottom: 30px; border-top: 1px solid #E5E7EB;">

        <form method="post" action="hasil_skrining.php">
            <input type="hidden" name="kategori" value="stres">
            
            <div class="question-item">
                <label class="question">1. Apakah Anda merasa sulit untuk bersantai atau mudah gelisah?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q1" value="0" required>
                        <span class="radio-text">Tidak pernah</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q1" value="1">
                        <span class="radio-text">Kadang-kadang</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q1" value="2">
                        <span class="radio-text">Sering</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q1" value="3">
                        <span class="radio-text">Hampir setiap hari</span>
                    </label>
                </div>
            </div>

            <div class="question-item">
                <label class="question">2. Apakah Anda khawatir berlebihan tentang masa depan atau hal-hal yang sulit Anda kendalikan?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q2" value="0" required>
                        <span class="radio-text">Tidak pernah</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q2" value="1">
                        <span class="radio-text">Kadang-kadang</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q2" value="2">
                        <span class="radio-text">Sering</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q2" value="3">
                        <span class="radio-text">Hampir setiap hari</span>
                    </label>
                </div>
            </div>

            <div class="question-item">
                <label class="question">3. Apakah Anda cenderung mudah marah, kesal, atau frustrasi?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q3" value="0" required>
                        <span class="radio-text">Tidak pernah</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q3" value="1">
                        <span class="radio-text">Kadang-kadang</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q3" value="2">
                        <span class="radio-text">Sering</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q3" value="3">
                        <span class="radio-text">Hampir setiap hari</span>
                    </label>
                </div>
            </div>
            
            <div class="question-item">
                <label class="question">4. Apakah Anda merasa kewalahan oleh semua tugas atau tanggung jawab Anda?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q4" value="0" required>
                        <span class="radio-text">Tidak pernah</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q4" value="1">
                        <span class="radio-text">Kadang-kadang</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q4" value="2">
                        <span class="radio-text">Sering</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q4" value="3">
                        <span class="radio-text">Hampir setiap hari</span>
                    </label>
                </div>
            </div>

            <div class="question-item">
                <label class="question">5. Apakah Anda mengalami gejala fisik seperti sakit kepala, tegang otot, atau jantung berdebar?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q5" value="0" required>
                        <span class="radio-text">Tidak pernah</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q5" value="1">
                        <span class="radio-text">Kadang-kadang</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q5" value="2">
                        <span class="radio-text">Sering</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q5" value="3">
                        <span class="radio-text">Hampir setiap hari</span>
                    </label>
                </div>
            </div>

            <div class="question-item">
                <label class="question">6. Apakah Anda merasa tidak mampu mengatasi masalah atau kesulitan yang muncul?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q6" value="0" required>
                        <span class="radio-text">Tidak pernah</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q6" value="1">
                        <span class="radio-text">Kadang-kadang</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q6" value="2">
                        <span class="radio-text">Sering</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q6" value="3">
                        <span class="radio-text">Hampir setiap hari</span>
                    </label>
                </div>
            </div>

            <div class="question-item">
                <label class="question">7. Apakah Anda merasa gelisah, tidak sabar, atau mudah tersinggung terhadap orang lain?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q7" value="0" required>
                        <span class="radio-text">Tidak pernah</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q7" value="1">
                        <span class="radio-text">Kadang-kadang</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q7" value="2">
                        <span class="radio-text">Sering</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q7" value="3">
                        <span class="radio-text">Hampir setiap hari</span>
                    </label>
                </div>
            </div>

            <div class="question-item">
                <label class="question">8. Apakah stres membuat Anda sulit tidur, atau menyebabkan tidur Anda terganggu (bukan karena masalah fisik)?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q8" value="0" required>
                        <span class="radio-text">Tidak pernah</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q8" value="1">
                        <span class="radio-text">Kadang-kadang</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q8" value="2">
                        <span class="radio-text">Sering</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q8" value="3">
                        <span class="radio-text">Hampir setiap hari</span>
                    </label>
                </div>
            </div>

            <div class="question-item">
                <label class="question">9. Apakah Anda kesulitan berkonsentrasi, fokus, atau membuat keputusan?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q9" value="0" required>
                        <span class="radio-text">Tidak pernah</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q9" value="1">
                        <span class="radio-text">Kadang-kadang</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q9" value="2">
                        <span class="radio-text">Sering</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q9" value="3">
                        <span class="radio-text">Hampir setiap hari</span>
                    </label>
                </div>
            </div>

            <div class="question-item">
                <label class="question">10. Apakah Anda merasa lemas atau kehilangan minat untuk melakukan aktivitas yang biasanya Anda nikmati?</label>
                <div class="radio-options">
                    <label class="radio-label">
                        <input type="radio" name="q10" value="0" required>
                        <span class="radio-text">Tidak pernah</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q10" value="1">
                        <span class="radio-text">Kadang-kadang</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q10" value="2">
                        <span class="radio-text">Sering</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q10" value="3">
                        <span class="radio-text">Hampir setiap hari</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="btn-submit">Lihat Hasil Tingkat Stres</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/_footer.php'; ?>