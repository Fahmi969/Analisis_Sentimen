<?= $this->extend('templates/default') ?>

<?= $this->section('content') ?>

<div class="klasifikasi-header text-center mb-4">
    <h2>Klasifikasi Sentimen</h2>
    <p>Proses klasifikasi menggunakan machine learning</p>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= esc($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= esc($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($can_classify) && !$can_classify): ?>
    <div class="step-card text-center py-4">
        <i class="fas fa-exclamation-circle fa-3x text-warning mb-3"></i>
        <h5>Preprocessing Diperlukan</h5>
        <p>Silakan upload dataset dan lakukan preprocessing terlebih dahulu sebelum melakukan klasifikasi.</p>
        <div class="mt-3">
            <a href="<?= base_url('dataset/uploadForm') ?>" class="btn btn-primary me-2">
                <i class="fas fa-upload me-2"></i>Upload Dataset
            </a>
            <a href="<?= base_url('preprocessing') ?>" class="btn btn-secondary">
                <i class="fas fa-cogs me-2"></i>Preprocessing
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="d-flex justify-content-center align-items-center gap-3 my-4 flex-wrap">
        <form action="<?= base_url('klasifikasi/process') ?>" method="post" class="mb-0" id="klasifikasiForm">
            <button type="submit" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow" id="klasifikasiBtn">
                <span class="btn-text">
                    <i class="fas fa-play me-2"></i>Mulai Klasifikasi
                </span>
                <div class="spinner-border spinner-border-sm d-none" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </button>
        </form>
        <a href="<?= base_url('klasifikasi/result') ?>" class="btn btn-info btn-lg px-5 py-3 rounded-pill shadow">
            <i class="fas fa-history me-2"></i>Lihat Hasil Terakhir
        </a>
    </div>

    <?php
    // Ambil data dari $classification_result
    $total_data = $classification_result['total_data'] ?? null;
    $train_size = $classification_result['train_size'] ?? null;
    $test_size = $classification_result['test_size'] ?? null;
    $accuracy = $classification_result['accuracy'] ?? null;
    $conf_matrix = $classification_result['confusion_matrix'] ?? null;
    $class_report = $classification_result['classification_report'] ?? null;

    // Jika classification_report masih string JSON, decode dulu
    if (is_string($class_report)) {
        $class_report = json_decode($class_report, true);
    }
    ?>

    <?php if (!empty($classification_result) && is_array($classification_result)): ?>
        <div class="results-section mt-4">
            <div class="results-header mb-3">
                <h3 class="fw-bold text-primary">Ringkasan Hasil Klasifikasi</h3>
            </div>
            <div class="results-content">
                <div class="row g-3 mb-4">
                    <div class="col-md-3 col-6">
                        <div class="card text-center border-primary shadow-sm h-100">
                            <div class="card-body">
                                <div class="fw-bold text-secondary">Total Data</div>
                                <div class="display-6 text-primary"><?= esc($total_data) ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card text-center border-info shadow-sm h-100">
                            <div class="card-body">
                                <div class="fw-bold text-secondary">Train Size</div>
                                <div class="display-6 text-info"><?= esc($train_size) ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card text-center border-warning shadow-sm h-100">
                            <div class="card-body">
                                <div class="fw-bold text-secondary">Test Size</div>
                                <div class="display-6 text-warning"><?= esc($test_size) ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card text-center border-success shadow-sm h-100">
                            <div class="card-body">
                                <div class="fw-bold text-secondary">Accuracy</div>
                                <div class="display-6 text-success"><?= isset($accuracy) ? number_format($accuracy * 100, 2) . '%' : '-' ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!empty($conf_matrix) && is_array($conf_matrix)): ?>
                <div class="mb-4">
                    <h5 class="fw-semibold text-primary">Confusion Matrix</h5>
                    <table class="table table-bordered w-auto mx-auto text-center align-middle shadow-sm">
                        <thead class="table-light">
                            <tr>
                                <th></th>
                                <th><span class="badge bg-success">Pred: Positif</span></th>
                                <th><span class="badge bg-danger">Pred: Negatif</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th><span class="badge bg-success">Actual: Positif</span></th>
                                <td><?= esc($conf_matrix[0][0]) ?></td>
                                <td><?= esc($conf_matrix[0][1]) ?></td>
                            </tr>
                            <tr>
                                <th><span class="badge bg-danger">Actual: Negatif</span></th>
                                <td><?= esc($conf_matrix[1][0]) ?></td>
                                <td><?= esc($conf_matrix[1][1]) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>

                <?php if (!empty($class_report) && is_array($class_report)): ?>
                <div class="mb-4">
                    <h5 class="fw-semibold text-primary">Classification Report</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered w-auto mx-auto text-center align-middle shadow-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Label</th>
                                    <th>Precision</th>
                                    <th>Recall</th>
                                    <th>F1-score</th>
                                    <th>Support</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (['Positif', 'Negatif'] as $label): ?>
                                    <?php if (isset($class_report[$label])): ?>
                                    <tr>
                                        <td>
                                            <span class="badge <?= $label === 'Positif' ? 'bg-success' : 'bg-danger' ?>">
                                                <?= esc($label) ?>
                                            </span>
                                        </td>
                                        <td><?= number_format($class_report[$label]['precision'] * 100, 2) ?>%</td>
                                        <td><?= number_format($class_report[$label]['recall'] * 100, 2) ?>%</td>
                                        <td><?= number_format($class_report[$label]['f1-score'] * 100, 2) ?>%</td>
                                        <td><?= esc($class_report[$label]['support']) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($classification_result['heatmap_base64'])): ?>
        <div class="results-section mt-4">
            <div class="results-header">
                <h4 class="fw-bold text-primary">Confusion Matrix (Heatmap)</h4>
            </div>
            <div class="results-content text-center">
                <img src="data:image/png;base64,<?= esc($classification_result['heatmap_base64']) ?>" alt="Heatmap" class="img-fluid rounded shadow border border-2 border-primary" style="max-width:400px;">
                <div class="mt-2">
                    <a href="<?= base_url('klasifikasi/downloadHeatmap') ?>" class="btn btn-success">
                        <i class="fas fa-download me-2"></i>Download Heatmap
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>

<?php endif; ?>

<div class="mt-4 text-center">
    <a href="<?= base_url('inputteks') ?>" class="btn btn-primary">
        <i class="fas fa-keyboard me-2"></i>Analisis Teks Baru
    </a>
</div>

<!-- Enhanced Loading Modal for Classification -->
<div class="modal fade loading-modal" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body">
        <div class="loading-spinner mb-4"></div>
        <h4 class="fw-bold text-primary mb-3">Sedang melakukan klasifikasi<span class="loading-dots"></span></h4>
        <p class="text-muted mb-4">Mohon tunggu, proses klasifikasi machine learning sedang berjalan. Ini mungkin memerlukan beberapa menit.</p>
        
        <!-- Progress Bar -->
        <div class="progress mb-4" style="height: 8px;">
          <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 0%" id="progressBar"></div>
        </div>
        
        <!-- Loading Steps -->
        <div class="loading-steps">
          <div class="loading-step" id="step1">
            <i class="fas fa-database"></i>
            <span>Memuat data preprocessing...</span>
          </div>
          <div class="loading-step" id="step2">
            <i class="fas fa-random"></i>
            <span>Membagi data training/testing...</span>
          </div>
          <div class="loading-step" id="step3">
            <i class="fas fa-brain"></i>
            <span>Melatih model SVM...</span>
          </div>
          <div class="loading-step" id="step4">
            <i class="fas fa-chart-line"></i>
            <span>Melakukan prediksi...</span>
          </div>
          <div class="loading-step" id="step5">
            <i class="fas fa-chart-bar"></i>
            <span>Menghitung metrik evaluasi...</span>
          </div>
          <div class="loading-step" id="step6">
            <i class="fas fa-save"></i>
            <span>Menyimpan hasil klasifikasi...</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('klasifikasiForm');
    const btn = document.getElementById('klasifikasiBtn');
    const btnText = btn.querySelector('.btn-text');
    const spinner = btn.querySelector('.spinner-border');
    const progressBar = document.getElementById('progressBar');
    const loadingSteps = document.querySelectorAll('.loading-step');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            // Show loading state on button
            btn.classList.add('btn-processing');
            btnText.style.opacity = '0';
            spinner.classList.remove('d-none');
            
            // Show modal
            const loadingModal = new bootstrap.Modal(document.getElementById('loadingModal'));
            loadingModal.show();
            
            // Simulate progress
            let progress = 0;
            let currentStep = 0;
            
            const progressInterval = setInterval(() => {
                progress += Math.random() * 12;
                if (progress > 100) progress = 100;
                
                progressBar.style.width = progress + '%';
                
                // Update steps
                if (progress > 15 && currentStep === 0) {
                    activateStep(0);
                    currentStep = 1;
                } else if (progress > 30 && currentStep === 1) {
                    activateStep(1);
                    currentStep = 2;
                } else if (progress > 45 && currentStep === 2) {
                    activateStep(2);
                    currentStep = 3;
                } else if (progress > 60 && currentStep === 3) {
                    activateStep(3);
                    currentStep = 4;
                } else if (progress > 75 && currentStep === 4) {
                    activateStep(4);
                    currentStep = 5;
                } else if (progress > 90 && currentStep === 5) {
                    activateStep(5);
                    currentStep = 6;
                }
                
                if (progress >= 100) {
                    clearInterval(progressInterval);
                }
            }, 600);
            
            // Reset button state when form is submitted
            setTimeout(() => {
                btn.classList.remove('btn-processing');
                btnText.style.opacity = '1';
                spinner.classList.add('d-none');
            }, 1000);
        });
    }
    
    function activateStep(stepIndex) {
        loadingSteps.forEach((step, index) => {
            if (index <= stepIndex) {
                step.classList.add('active');
            } else {
                step.classList.remove('active');
            }
        });
    }
});
</script>

<?= $this->endSection() ?>