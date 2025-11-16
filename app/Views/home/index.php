<?= $this->extend('templates/default') ?>

<?= $this->section('content') ?>
<style>
    .menu-card {
        transition: transform 0.3s cubic-bezier(.4,2,.6,1), box-shadow 0.3s;
        opacity: 0;
        transform: translateY(40px) scale(0.97);
        animation: fadeInUp 0.7s forwards;
    }
    .menu-card:hover {
        transform: translateY(-8px) scale(1.03);
        box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,.15);
        z-index: 2;
    }
    /* Animasi delay untuk tiap card */
    .menu-card:nth-child(1) { animation-delay: 0.1s; }
    .menu-card:nth-child(2) { animation-delay: 0.2s; }
    .menu-card:nth-child(3) { animation-delay: 0.3s; }
    .menu-card:nth-child(4) { animation-delay: 0.4s; }
    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    /* Tombol besar animasi */
    .btn-anim {
        opacity: 0;
        transform: translateY(30px) scale(0.97);
        animation: fadeInUp 0.7s 0.5s forwards;
    }
</style>
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold text-primary mb-2">Selamat Datang di Sentiment App</h1>
        <p class="lead text-secondary">Aplikasi analisis sentimen berbasis Machine Learning</p>
    </div>
    <div class="row g-4 justify-content-center">
        <div class="col-md-3 menu-card">
            <div class="card border-0 shadow h-100 bg-gradient bg-primary text-white">
                <div class="card-body text-center">
                    <i class="fas fa-database fa-3x mb-3"></i>
                    <h5 class="card-title fw-bold">Upload Dataset</h5>
                    <p class="card-text">Unggah data Anda untuk mulai proses analisis sentimen.</p>
                    <a href="<?= base_url('dataset/uploadForm') ?>" class="btn btn-light fw-bold">
                        <i class="fas fa-upload me-2"></i>Upload Dataset
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-3 menu-card">
            <div class="card border-0 shadow h-100 bg-gradient bg-success text-white">
                <div class="card-body text-center">
                    <i class="fas fa-cogs fa-3x mb-3"></i>
                    <h5 class="card-title fw-bold">Preprocessing</h5>
                    <p class="card-text">Bersihkan dan siapkan data sebelum klasifikasi.</p>
                    <a href="<?= base_url('preprocessing') ?>" class="btn btn-light fw-bold">
                        <i class="fas fa-cogs me-2"></i>Preprocessing
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-3 menu-card">
            <div class="card border-0 shadow h-100 bg-gradient bg-warning text-dark">
                <div class="card-body text-center">
                    <i class="fas fa-robot fa-3x mb-3"></i>
                    <h5 class="card-title fw-bold">Klasifikasi</h5>
                    <p class="card-text">Lakukan klasifikasi sentimen pada data Anda.</p>
                    <a href="<?= base_url('klasifikasi') ?>" class="btn btn-light fw-bold">
                        <i class="fas fa-play me-2"></i>Klasifikasi
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-3 menu-card">
            <div class="card border-0 shadow h-100 bg-gradient bg-info text-white">
                <div class="card-body text-center">
                    <i class="fas fa-chart-bar fa-3x mb-3"></i>
                    <h5 class="card-title fw-bold">Visualisasi</h5>
                    <p class="card-text">Lihat grafik dan visualisasi hasil analisis sentimen.</p>
                    <a href="<?= base_url('visualisasi') ?>" class="btn btn-light fw-bold">
                        <i class="fas fa-chart-bar me-2"></i>Visualisasi
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="text-center mt-5">
        <a href="<?= base_url('inputteks') ?>" class="btn btn-lg btn-info text-white fw-bold shadow btn-anim">
            <i class="fas fa-keyboard me-2"></i>Analisis Teks Baru
        </a>
    </div>
</div>
<?= $this->endSection() ?>