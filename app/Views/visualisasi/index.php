<?= $this->extend('templates/default') ?>

<?= $this->section('content') ?>
<div class="visualisasi-header">
    <h2>Visualisasi Sentimen</h2>
    <p>Analisis visual distribusi sentimen dan kata-kata kunci</p>
</div>

<?php if (!$visual): ?>
    <div class="step-card">
        <div class="text-center py-4">
            <i class="fas fa-chart-bar fa-3x text-warning mb-3"></i>
            <h5>Data Belum Tersedia</h5>
            <p>Silakan lakukan preprocessing terlebih dahulu untuk melihat visualisasi.</p>
            <a href="<?= base_url('preprocessing') ?>" class="btn btn-primary">
                <i class="fas fa-cogs me-2"></i>Mulai Preprocessing
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-md-6">
            <div class="chart-container">
                <div class="chart-header d-flex justify-content-between align-items-center">
                    <h4 class="chart-title">Distribusi Sentimen</h4>
                    <a href="<?= site_url('visualisasi/saveVisualisasi/pie') ?>" class="btn btn-sm btn-primary">
                        <i class="fas fa-download me-1"></i>Download PNG
                    </a>
                </div>
                <div class="text-center">
                    <img src="data:image/png;base64,<?= $visual['pie_chart_base64'] ?>" 
                         alt="Pie Chart Sentimen" 
                         class="img-fluid" />
                </div>
                <div class="stats-grid mt-4">
                    <div class="stat-card">
                        <i class="fas fa-smile text-success"></i>
                        <h4><?= $visual['positif'] ?></h4>
                        <p>Positif (<?= number_format($visual['persen_positif'], 2) ?>%)</p>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-frown text-danger"></i>
                        <h4><?= $visual['negatif'] ?></h4>
                        <p>Negatif (<?= number_format($visual['persen_negatif'], 2) ?>%)</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="chart-container">
                <div class="chart-header d-flex justify-content-between align-items-center">
                    <h4 class="chart-title">Word Cloud Positif</h4>
                    <a href="<?= site_url('visualisasi/saveVisualisasi/wordcloud_pos') ?>" class="btn btn-sm btn-primary">
                        <i class="fas fa-download me-1"></i>Download PNG
                    </a>
                </div>
                <div class="text-center">
                    <?php if (!empty($visual['wordcloud_positif_base64'])): ?>
                        <img src="data:image/png;base64,<?= $visual['wordcloud_positif_base64'] ?>" 
                             alt="Word Cloud Positif" 
                             class="img-fluid" />
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Word cloud belum tersedia
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="chart-container">
                <div class="chart-header d-flex justify-content-between align-items-center">
                    <h4 class="chart-title">Word Cloud Negatif</h4>
                    <a href="<?= site_url('visualisasi/saveVisualisasi/wordcloud_neg') ?>" class="btn btn-sm btn-primary">
                        <i class="fas fa-download me-1"></i>Download PNG
                    </a>
                </div>
                <div class="text-center">
                    <?php if (!empty($visual['wordcloud_negatif_base64'])): ?>
                        <img src="data:image/png;base64,<?= $visual['wordcloud_negatif_base64'] ?>" 
                             alt="Word Cloud Negatif" 
                             class="img-fluid" />
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Word cloud belum tersedia
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>