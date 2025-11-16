<?= $this->extend('templates/default') ?>

<?= $this->section('content') ?>

<div class="preprocessing-header text-center mb-4 bg-primary text-white rounded shadow py-4">
    <h2 class="fw-bold mb-2">Preprocessing</h2>
</div>

<?php if (isset($error) && $error): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= esc($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($message) && $message): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= esc($message) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="preprocessing-steps">
    <?php if ($dataset_available): ?>
        <div class="d-flex justify-content-center my-4">
            <form id="preprocessingForm" action="<?= base_url('preprocessing/process') ?>" method="post">
                <button type="submit" class="btn btn-primary btn-lg px-5 py-3 shadow rounded-pill btn-anim" id="preprocessingBtn" style="font-size:1.3rem;">
                    <span class="btn-text">
                        <i class="fas fa-cogs me-2"></i> Mulai Preprocessing
                    </span>
                    <div class="spinner-border spinner-border-sm d-none" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </button>
            </form>
        </div>
    <?php else: ?>
        <div class="step-card">
            <div class="text-center py-4">
                <i class="fas fa-exclamation-circle fa-3x text-warning mb-3"></i>
                <h5>Dataset Belum Tersedia</h5>
                <p>Silakan upload dataset terlebih dahulu untuk memulai preprocessing.</p>
                <a href="<?= base_url('dataset/uploadForm') ?>" class="btn btn-primary">
                    <i class="fas fa-upload me-2"></i>Upload Dataset
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php if (!empty($stats)): ?>
    <div class="results-section mt-4">
        <div class="results-header mb-3">
            <h4 class="fw-bold text-primary">Statistik Preprocessing</h4>
        </div>
        <div class="results-content">
            <div class="row g-3">
                <div class="col-md-3 stat-card">
                    <div class="card border-0 shadow h-100 bg-gradient bg-info text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-database fa-2x mb-2"></i>
                            <h6 class="fw-bold mt-2">Total Data</h6>
                            <h2><?= number_format($stats['total_data']) ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 stat-card">
                    <div class="card border-0 shadow h-100 bg-gradient bg-success text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-check-circle fa-2x mb-2"></i>
                            <h6 class="fw-bold mt-2">Data Valid</h6>
                            <h2><?= number_format($stats['valid_data']) ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 stat-card">
                    <div class="card border-0 shadow h-100 bg-gradient bg-danger text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-times-circle fa-2x mb-2"></i>
                            <h6 class="fw-bold mt-2">Data Error</h6>
                            <h2><?= number_format($stats['error_data']) ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 stat-card">
                    <div class="card border-0 shadow h-100 bg-gradient bg-primary text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-percentage fa-2x mb-2"></i>
                            <h6 class="fw-bold mt-2">Tingkat Keberhasilan</h6>
                            <h2><?= number_format($stats['success_rate'], 2) ?>%</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if (!empty($preprocessing_stats)): ?>
    <div class="results-section mt-4">
        <div class="results-header">
            <h4 class="fw-bold text-primary">Log Preprocessing</h4>
        </div>
        <div class="results-content">
            <pre class="bg-light p-3 rounded"><code><?= esc($preprocessing_stats) ?></code></pre>
        </div>
    </div>
<?php endif; ?>

<?php if (!empty($error_logs)): ?>
    <div class="results-section mt-4">
        <div class="results-header">
            <h4 class="fw-bold text-danger">Log Error</h4>
        </div>
        <div class="results-content">
            <pre class="bg-light p-3 rounded text-danger"><code><?= esc($error_logs) ?></code></pre>
        </div>
    </div>
<?php endif; ?>

<?php if (!empty($top_tfidf)): ?>
    <div class="results-section mt-4">
        <div class="results-header">
            <h4 class="fw-bold text-primary">Top 10 Rata-rata TF-IDF Seluruh Dataset</h4>
        </div>
        <div class="results-content">
            <table class="table table-striped table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Kata</th>
                        <th>Rata-rata TF-IDF</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($top_tfidf as $term => $score): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($term) ?></td>
                            <td><?= number_format($score, 6) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php if (!empty($preprocessed_data)): ?>
    <div class="results-section mt-4">
        <div class="results-header">
            <h4 class="fw-bold text-primary">Hasil Preprocessing</h4>
        </div>
        <div class="results-content">
            <div class="table-responsive">
                <table class="table table-striped align-middle" id="preprocessingTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Teks Asli</th>
                            <th>Cleaning</th>
                            <th>Case Folding</th>
                            <th>Tokenisasi</th>
                            <th>Stopword</th>
                            <th>Stemming</th>
                            <th>Label</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($preprocessed_data as $index => $data): ?>
                            <tr>
                                <td><?= (($current_page - 1) * $rows_per_page) + $index + 1 ?></td>
                                <td><?= esc($data['raw_text'] ?? '') ?></td>
                                <td><?= esc($data['no_consecutive_repeated_words_text'] ?? '') ?></td>
                                <td><?= esc($data['lowercased_text'] ?? '') ?></td>
                                <td><?= isset($data['tokenized_text']) ? esc(implode(', ', $data['tokenized_text'])) : '' ?></td>
                                <td><?= isset($data['stopword_removed_text']) ? esc(implode(', ', $data['stopword_removed_text'])) : '' ?></td>
                                <td><?= isset($data['stemmed_text']) ? esc(implode(', ', $data['stemmed_text'])) : '' ?></td>
                                <td>
                                    <?php if (isset($data['label'])): ?>
                                        <span class="badge bg-<?= $data['label'] === 'Positif' ? 'success' : 'danger' ?>">
                                            <?= esc($data['label']) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <!-- Pagination Controls -->
                <nav>
                  <ul class="pagination justify-content-center">
                    <?php
                    $max_links = 5;
                    $start = max(1, $current_page - floor($max_links / 2));
                    $end = min($total_pages, $start + $max_links - 1);
                    if ($end - $start + 1 < $max_links) {
                        $start = max(1, $end - $max_links + 1);
                    }
                    ?>

                    <?php if ($current_page > 1): ?>
                      <li class="page-item">
                        <a class="page-link" href="?page=1">&laquo; First</a>
                      </li>
                      <li class="page-item">
                        <a class="page-link" href="?page=<?= $current_page - 1 ?>">Previous</a>
                      </li>
                    <?php endif; ?>

                    <?php for ($i = $start; $i <= $end; $i++): ?>
                      <li class="page-item<?= $i == $current_page ? ' active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                      </li>
                    <?php endfor; ?>

                    <?php if ($current_page < $total_pages): ?>
                      <li class="page-item">
                        <a class="page-link" href="?page=<?= $current_page + 1 ?>">Next</a>
                      </li>
                      <li class="page-item">
                        <a class="page-link" href="?page=<?= $total_pages ?>">Last &raquo;</a>
                      </li>
                    <?php endif; ?>
                  </ul>
                </nav>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Enhanced Loading Modal -->
<div class="modal fade loading-modal" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body">
        <div class="loading-spinner mb-4"></div>
        <h4 class="fw-bold text-primary mb-3">Sedang memproses data<span class="loading-dots"></span></h4>
        <p class="text-muted mb-4">Mohon tunggu, proses preprocessing sedang berjalan. Ini mungkin memerlukan beberapa menit tergantung jumlah data.</p>
        
        <!-- Progress Bar -->
        <div class="progress mb-4" style="height: 8px;">
          <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 0%" id="progressBar"></div>
        </div>
        
        <!-- Loading Steps -->
        <div class="loading-steps">
          <div class="loading-step" id="step1">
            <i class="fas fa-file-csv"></i>
            <span>Membaca dataset...</span>
          </div>
          <div class="loading-step" id="step2">
            <i class="fas fa-broom"></i>
            <span>Membersihkan data...</span>
          </div>
          <div class="loading-step" id="step3">
            <i class="fas fa-language"></i>
            <span>Tokenisasi dan stemming...</span>
          </div>
          <div class="loading-step" id="step4">
            <i class="fas fa-chart-bar"></i>
            <span>Menghitung TF-IDF...</span>
          </div>
          <div class="loading-step" id="step5">
            <i class="fas fa-save"></i>
            <span>Menyimpan hasil...</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->section('scripts') ?>
<script>
console.log('=== PREPROCESSING SCRIPT LOADED ===');

// Wait for page to be fully loaded
window.addEventListener('load', function() {
    console.log('=== PAGE FULLY LOADED ===');
    
    // Check all elements
    const form = document.getElementById('preprocessingForm');
    const btn = document.getElementById('preprocessingBtn');
    const modal = document.getElementById('loadingModal');
    const progressBar = document.getElementById('progressBar');
    const loadingSteps = document.querySelectorAll('.loading-step');
    
    console.log('=== ELEMENT CHECK ===');
    console.log('Form:', form);
    console.log('Button:', btn);
    console.log('Modal:', modal);
    console.log('Progress Bar:', progressBar);
    console.log('Loading Steps:', loadingSteps.length);
    
    if (form && btn) {
        console.log('Form and button found, adding event listener');
        
        form.addEventListener('submit', function(e) {
            console.log('=== FORM SUBMITTED ===');
            
            // Show loading state on button
            const btnText = btn.querySelector('.btn-text');
            const spinner = btn.querySelector('.spinner-border');
            
            console.log('Button text:', btnText);
            console.log('Spinner:', spinner);
            
            if (btnText && spinner) {
                console.log('Adding btn-processing class');
                btn.classList.add('btn-processing');
                btnText.style.opacity = '0';
                spinner.classList.remove('d-none');
            }
            
            // Show modal immediately
            if (modal) {
                console.log('Showing modal manually');
                modal.style.display = 'block';
                modal.classList.add('show');
                document.body.classList.add('modal-open');
                
                // Add backdrop
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                document.body.appendChild(backdrop);
                
                console.log('Modal shown manually');
            } else {
                console.error('Modal not found');
            }
            
            // Start progress animation
            if (progressBar) {
                console.log('Starting progress animation');
                let progress = 0;
                const interval = setInterval(() => {
                    progress += 2;
                    progressBar.style.width = progress + '%';
                    
                    // Update steps
                    if (progress > 20) activateStep(0);
                    if (progress > 40) activateStep(1);
                    if (progress > 60) activateStep(2);
                    if (progress > 80) activateStep(3);
                    if (progress > 95) activateStep(4);
                    
                    if (progress >= 100) {
                        clearInterval(interval);
                        console.log('Progress completed');
                    }
                }, 100);
            } else {
                console.error('Progress bar not found');
            }
            
            function activateStep(stepIndex) {
                console.log('Activating step:', stepIndex);
                loadingSteps.forEach((step, index) => {
                    if (index <= stepIndex) {
                        step.classList.add('active');
                    } else {
                        step.classList.remove('active');
                    }
                });
            }
        });
    } else {
        console.error('Form or button not found');
        console.log('Form:', form);
        console.log('Button:', btn);
    }
});
</script>
<?= $this->endSection() ?>

<?= $this->endSection() ?>