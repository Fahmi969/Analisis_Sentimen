<?= $this->extend('templates/default') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <!-- Header Section -->
    <div class="upload-header" data-aos="fade-up">
        <h2>Upload Dataset</h2>
        <p>Upload file CSV yang berisi data ulasan untuk analisis sentimen</p>
    </div>

    <div class="upload-section">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <!-- Upload Card -->
                <div class="upload-card" data-aos="fade-up">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?= esc($error) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Upload Area -->
                    <div class="upload-area" id="drop-zone">
                        <form action="<?= base_url('dataset/upload') ?>" method="post" enctype="multipart/form-data" id="upload-form">
                            <div class="upload-content text-center">
                                <i class="fas fa-cloud-upload-alt fa-3x mb-3"></i>
                                <h4>Upload Dataset</h4>
                                <p class="text-muted">Drag & drop file CSV atau klik untuk memilih</p>
                                
                                <!-- File Input -->
                                <div class="upload-input">
                                    <input type="file" 
                                           class="form-control" 
                                           id="dataset" 
                                           name="dataset" 
                                           accept=".csv" 
                                           required>
                                </div>

                                <!-- Requirements -->
                                <div class="upload-requirements mt-4">
                                    <h5>Persyaratan File:</h5>
                                    <ul class="list-unstyled">
                                        <li><i class="fas fa-check-circle text-success me-2"></i>Format file: CSV</li>
                                        <li><i class="fas fa-check-circle text-success me-2"></i>Kolom wajib: 'Ulasan'</li>
                                        <li><i class="fas fa-check-circle text-success me-2"></i>Encoding: UTF-8</li>
                                    </ul>
                                </div>

                                <!-- Selected File Info -->
                                <div class="selected-file mt-4 d-none">
                                    <h5>File Terpilih:</h5>
                                    <p class="file-info mb-0">
                                        <i class="fas fa-file-csv me-2"></i>
                                        <span id="file-name">Belum ada file dipilih</span>
                                    </p>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="upload-actions">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-upload me-2"></i>Upload Dataset
                                </button>
                                <a href="<?= base_url('dataset') ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Help Section -->
                <div class="upload-help mt-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="help-header">
                        <h5><i class="fas fa-info-circle me-2"></i>Panduan Upload</h5>
                    </div>
                    <div class="help-content">
                        <ol>
                            <li>Siapkan file CSV dengan kolom 'Ulasan' yang berisi teks yang akan dianalisis</li>
                            <li>Pastikan encoding file adalah UTF-8 untuk menghindari masalah karakter</li>
                            <li>File tidak boleh melebihi 2MB</li>
                            <li>Hindari baris kosong atau data yang tidak valid</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('dataset');
    const fileInfo = document.querySelector('.selected-file');
    const fileName = document.getElementById('file-name');

    // Handle file selection
    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            fileInfo.classList.remove('d-none');
            fileName.textContent = file.name;
            dropZone.classList.add('has-file');
        } else {
            fileInfo.classList.add('d-none');
            fileName.textContent = 'Belum ada file dipilih';
            dropZone.classList.remove('has-file');
        }
    });

    // Handle drag and drop events
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, unhighlight, false);
    });

    function highlight(e) {
        dropZone.classList.add('drag-over');
    }

    function unhighlight(e) {
        dropZone.classList.remove('drag-over');
    }

    dropZone.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const file = dt.files[0];
        
        if (file && file.type === 'text/csv') {
            fileInput.files = dt.files;
            fileInfo.classList.remove('d-none');
            fileName.textContent = file.name;
            dropZone.classList.add('has-file');
        }
    }
});
</script>
<?= $this->endSection() ?>