<?= $this->extend('templates/default') ?>

<?= $this->section('content') ?>
<div class="bg-gradient-primary text-white py-5">
    <div class="header-pattern"></div>
    <div class="container-fluid px-4">
        <div class="row align-items-center">
            <div class="col-lg-8" data-aos="fade-right">
                <h2 class="display-4 fw-bold mb-2">Dataset Analisis Sentimen</h2>
                <p class="lead mb-0 opacity-90">Kelola dan visualisasikan dataset untuk analisis sentimen yang akurat dan terstruktur</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0" data-aos="fade-left">
                <?php if (isset($dataset) && is_array($dataset) && !empty($dataset)): ?>
                    <div class="header-actions d-flex justify-content-lg-end gap-2">
                        <a href="<?= base_url('dataset/uploadForm') ?>" class="btn btn-light btn-lg">
                            <i class="fas fa-upload me-2"></i>Upload Dataset Baru
                        </a>
                        <a href="<?= base_url('dataset/deleteAll') ?>" class="btn btn-danger btn-lg" 
                           onclick="return confirm('Apakah Anda yakin ingin menghapus semua data? Tindakan ini tidak dapat dibatalkan.')">
                            <i class="fas fa-trash me-2"></i>Hapus Semua
                        </a>
                    </div>
                <?php else: ?>
                    <div class="header-actions">
                        <a href="<?= base_url('dataset/uploadForm') ?>" class="btn btn-light btn-lg">
                            <i class="fas fa-upload me-2"></i>Upload Dataset
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-4 py-4">
    <?php if (isset($message)): ?>
        <div class="alert alert-success alert-dismissible fade show" data-aos="fade-up">
            <i class="fas fa-check-circle me-2"></i><?= esc($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" data-aos="fade-up">
            <i class="fas fa-exclamation-circle me-2"></i><?= esc($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($dataset) && is_array($dataset) && !empty($dataset)): ?>
        <div class="stats-overview mb-4">
            <div class="row">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-card bg-white shadow-sm rounded-3 p-4 text-center border-top border-primary border-4">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-database text-primary fa-2x"></i>
                        </div>
                        <h3 class="stat-value display-5 fw-bold text-primary"><?= count($dataset) ?></h3>
                        <p class="stat-label mb-0 text-muted">Total Data</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-card bg-white shadow-sm rounded-3 p-4 text-center border-top border-success border-4">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-smile text-success fa-2x"></i>
                        </div>
                        <h3 class="stat-value display-5 fw-bold text-success"><?= array_sum(array_map(function($row) { return $row['sentiment'] === 'Positif' ? 1 : 0; }, $dataset)) ?></h3>
                        <p class="stat-label mb-0 text-muted">Sentimen Positif</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-card bg-white shadow-sm rounded-3 p-4 text-center border-top border-danger border-4">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-frown text-danger fa-2x"></i>
                        </div>
                        <h3 class="stat-value display-5 fw-bold text-danger"><?= array_sum(array_map(function($row) { return $row['sentiment'] === 'Negatif' ? 1 : 0; }, $dataset)) ?></h3>
                        <p class="stat-label mb-0 text-muted">Sentimen Negatif</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="dataset-table bg-white shadow-sm rounded-3 p-4" data-aos="fade-up">
            <div class="table-header d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">
                    <i class="fas fa-table me-2"></i>
                    Data Review
                </h5>
                <div class="table-actions">
                    <div class="input-group">
                        <input type="text" class="form-control" id="searchInput" placeholder="Cari review...">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover" id="datasetTable">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="60%">Review</th>
                            <th class="text-center" width="15%">Sentiment</th>
                            <th class="text-center" width="20%">Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($dataset as $row): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= esc($row['review']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-<?= $row['sentiment'] === 'Positif' ? 'success' : 'danger' ?> rounded-pill">
                                        <i class="fas fa-<?= $row['sentiment'] === 'Positif' ? 'smile' : 'frown' ?> me-1"></i>
                                        <?= esc($row['sentiment'] ?? '-') ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    <?= esc($row['created_at'] ?? '-') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-state text-center py-5" data-aos="fade-up">
            <div class="empty-state-icon mb-4">
                <i class="fas fa-database fa-4x text-muted"></i>
            </div>
            <h5>Belum Ada Dataset</h5>
            <p class="text-muted mb-4">Upload dataset untuk memulai analisis sentimen</p>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const datasetTable = document.getElementById('datasetTable');
    
    if (searchInput && datasetTable) {
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = datasetTable.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
            
            Array.from(rows).forEach(row => {
                const reviewText = row.getElementsByTagName('td')[1].textContent.toLowerCase();
                row.style.display = reviewText.includes(searchTerm) ? '' : 'none';
            });
        });
    }
});
</script>

<?= $this->endSection() ?>