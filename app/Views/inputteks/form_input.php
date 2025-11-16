<?= $this->extend('templates/default') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <!-- Header Section -->
    <div class="input-teks-header text-center mb-4" data-aos="fade-up">
        <h2 class="mb-2">Analisis Sentimen Teks</h2>
        <p class="lead text-muted">Masukkan teks untuk menganalisis sentimennya secara instan</p>
    </div>

    <?php if (!$can_classify): ?>
        <!-- Warning Card -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="step-card bg-light p-4 rounded-3 text-center" data-aos="fade-up">
                    <i class="fas fa-exclamation-circle fa-3x text-warning mb-3"></i>
                    <h5 class="mb-3">Klasifikasi Diperlukan</h5>
                    <p class="text-muted mb-4">Anda harus melakukan klasifikasi terlebih dahulu sebelum bisa menggunakan fitur ini.</p>
                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                        <a href="<?= base_url('klasifikasi') ?>" class="btn btn-primary px-4">
                            <i class="fas fa-brain me-2"></i>Mulai Klasifikasi
                        </a>
                        <a href="<?= base_url('dataset') ?>" class="btn btn-outline-secondary px-4">
                            <i class="fas fa-database me-2"></i>Upload Dataset
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Input Form Card -->
                <div class="input-card bg-white p-4 rounded-3 shadow-sm mb-4" data-aos="fade-up">
                    <form action="<?= base_url('inputteks/process') ?>" method="post" id="sentiment-form">
                        <div class="mb-4">
                            <label for="text" class="form-label d-flex align-items-center">
                                <i class="fas fa-pen me-2 text-primary"></i>
                                <span>Masukkan teks yang ingin dianalisis:</span>
                            </label>
                            <div class="position-relative">
                                <textarea class="form-control" 
                                          id="text" 
                                          name="text" 
                                          rows="5" 
                                          required 
                                          placeholder="Ketik atau paste teks di sini..."
                                          style="resize: vertical; min-height: 120px;"
                                          <?= !$can_classify ? 'disabled' : '' ?>><?= esc($text ?? '') ?></textarea>
                                <div class="d-flex justify-content-end align-items-center gap-3 mt-2 text-muted small">
                                    <span class="char-counter"><?= isset($text) ? strlen($text) : 0 ?> karakter</span>
                                    <span class="vr"></span>
                                    <span class="word-counter"><?= isset($text) ? str_word_count($text) : 0 ?> kata</span>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4" <?= !$can_classify ? 'disabled' : '' ?>>
                                <i class="fas fa-search me-2"></i>Analisis Sentimen
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="reset-btn">
                                <i class="fas fa-redo me-2"></i>Reset
                            </button>
                        </div>
                    </form>
                </div>

                <?php if (isset($error) && $error): ?>
                    <div class="alert alert-danger shadow-sm mb-4" data-aos="fade-up">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?= esc($error) ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($sentiment) && !$error): ?>
                    <!-- Result Card -->
                    <div class="result-card p-4 rounded-3 shadow-sm mb-4 <?= $sentiment === 'Positif' ? 'positive' : 'negative' ?>" data-aos="fade-up" id="result-card">
                        <div class="text-center mb-4">
                            <div class="result-icon mb-3">
                                <?php if ($sentiment === 'Positif' || $sentiment === 1 || $sentiment === '1'): ?>
                                    <span style="font-size:3rem;color:#28a745;">😊</span>
                                    <h3 class="sentiment-label text-success mt-2">Positif</h3>
                                <?php elseif ($sentiment === 'Negatif' || $sentiment === 0 || $sentiment === '0'): ?>
                                    <span style="font-size:3rem;color:#dc3545;">😡</span>
                                    <h3 class="sentiment-label text-danger mt-2">Negatif</h3>
                                <?php else: ?>
                                    <span style="font-size:3rem;">❓</span>
                                    <h3 class="sentiment-label mt-2"><?= esc($sentiment) ?></h3>
                                <?php endif; ?>
                            </div>
                            <div class="analyzed-text bg-light p-4 rounded-3">
                                <h5 class="mb-3">Teks yang Dianalisis:</h5>
                                <p class="text-content mb-0"><?= esc($text) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Tips Card -->
                <div class="tips-card bg-light p-4 rounded-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-lightbulb text-warning me-2"></i>
                        <h4 class="mb-0">Tips Penggunaan</h4>
                    </div>
                    <ul class="tips-list list-unstyled mb-0">
                        <li class="d-flex align-items-center mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Masukkan teks dalam Bahasa Indonesia</span>
                        </li>
                        <li class="d-flex align-items-center mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Teks sebaiknya mengandung opini atau sentimen</span>
                        </li>
                        <li class="d-flex align-items-center mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Hindari teks yang terlalu pendek atau ambigu</span>
                        </li>
                        <li class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Pastikan teks tidak mengandung spam atau karakter khusus</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('text');
    const charCounter = document.querySelector('.char-counter');
    const wordCounter = document.querySelector('.word-counter');
    const form = document.getElementById('sentiment-form');
    const resetBtn = document.getElementById('reset-btn');
    const resultCard = document.getElementById('result-card');
    
    function updateCounters() {
        const text = textarea.value;
        const charCount = text.length;
        const wordCount = text.trim() === '' ? 0 : text.trim().split(/\s+/).length;
        
        charCounter.textContent = `${charCount} karakter`;
        wordCounter.textContent = `${wordCount} kata`;
    }
    
    function resetForm() {
        // Reset textarea
        textarea.value = '';
        
        // Reset counters
        updateCounters();
        
        // Hide result card if exists
        if (resultCard) {
            resultCard.style.display = 'none';
        }
        
        // Remove any existing error messages
        const existingAlerts = document.querySelectorAll('.alert');
        existingAlerts.forEach(alert => {
            if (alert.classList.contains('alert-danger') || alert.classList.contains('alert-success')) {
                alert.remove();
            }
        });
        
        // Focus on textarea
        textarea.focus();
        
        // Show success message
        showResetMessage();
        
        // Scroll to top of form
        textarea.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    
    function showResetMessage() {
        // Remove any existing reset messages first
        const existingMessages = document.querySelectorAll('.alert-success');
        existingMessages.forEach(msg => {
            if (msg.textContent.includes('Form berhasil direset')) {
                msg.remove();
            }
        });
        
        // Create temporary success message
        const messageDiv = document.createElement('div');
        messageDiv.className = 'alert alert-success alert-dismissible fade show';
        messageDiv.innerHTML = `
            <i class="fas fa-check-circle me-2"></i>
            Form berhasil direset
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        // Insert message before form
        const inputCard = document.querySelector('.input-card');
        if (inputCard && inputCard.parentNode) {
            inputCard.parentNode.insertBefore(messageDiv, inputCard);
        }
        
        // Auto remove after 3 seconds
        setTimeout(() => {
            if (messageDiv.parentNode) {
                messageDiv.remove();
            }
        }, 3000);
    }
    
    // Event listeners
    textarea.addEventListener('input', updateCounters);
    
    resetBtn.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Confirm reset if there's text or results
        if (textarea.value.trim() !== '' || resultCard) {
            if (confirm('Apakah Anda yakin ingin mereset form? Semua data akan dihapus.')) {
                resetForm();
            }
        } else {
            // If form is already empty, just show message
            showResetMessage();
        }
    });
    
    // Handle form reset event (if user uses browser's reset)
    form.addEventListener('reset', function(e) {
        setTimeout(() => {
            updateCounters();
            if (resultCard) {
                resultCard.style.display = 'none';
            }
        }, 0);
    });

    // Inisialisasi counter saat halaman dimuat
    updateCounters();
    
    // Add keyboard shortcut for reset (Ctrl+R)
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.key === 'r' && document.activeElement === textarea) {
            e.preventDefault();
            resetBtn.click();
        }
    });
});
</script>

<?= $this->endSection() ?>