<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sentiment Analysis App</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- AnyChart -->
    <script src="https://cdn.anychart.com/releases/8.11.0/js/anychart-core.min.js"></script>
    <script src="https://cdn.anychart.com/releases/8.11.0/js/anychart-tag-cloud.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom CSS -->
    <link href="<?= base_url('assets/css/theme.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/navbar.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/footer.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/loader.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/loading-animations.css') ?>" rel="stylesheet">
    
    <!-- Page Specific CSS -->
    <?php if (strpos(current_url(), 'home') !== false || current_url() === base_url()): ?>
        <link href="<?= base_url('assets/css/home.css') ?>" rel="stylesheet">
    <?php endif; ?>
    
    <?php if (strpos(current_url(), 'dataset') !== false): ?>
        <link href="<?= base_url('assets/css/dataset.css') ?>" rel="stylesheet">
    <?php endif; ?>
    
    <?php if (strpos(current_url(), 'preprocessing') !== false): ?>
        <link href="<?= base_url('assets/css/preprocessing.css') ?>" rel="stylesheet">
    <?php endif; ?>
    
    <?php if (strpos(current_url(), 'klasifikasi') !== false): ?>
        <link href="<?= base_url('assets/css/klasifikasi.css') ?>" rel="stylesheet">
    <?php endif; ?>
    
    <?php if (strpos(current_url(), 'visualisasi') !== false): ?>
        <link href="<?= base_url('assets/css/visualisasi.css') ?>" rel="stylesheet">
    <?php endif; ?>
    
    <?php if (strpos(current_url(), 'input_teks') !== false): ?>
        <link href="<?= base_url('assets/css/input_teks.css') ?>" rel="stylesheet">
    <?php endif; ?>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="<?= base_url() ?>">
                <i class="fas fa-brain"></i> Sentiment Analysis
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= current_url() === base_url() ? 'active' : '' ?>" href="<?= base_url() ?>">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'dataset') !== false ? 'active' : '' ?>" href="<?= base_url('dataset') ?>">
                            <i class="fas fa-database"></i> Dataset
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'preprocessing') !== false ? 'active' : '' ?>" href="<?= base_url('preprocessing') ?>">
                            <i class="fas fa-cogs"></i> Preprocessing
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'klasifikasi') !== false ? 'active' : '' ?>" href="<?= base_url('klasifikasi') ?>">
                            <i class="fas fa-brain"></i> Klasifikasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'visualisasi') !== false ? 'active' : '' ?>" href="<?= base_url('visualisasi') ?>">
                            <i class="fas fa-chart-bar"></i> Visualisasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'inputteks') !== false ? 'active' : '' ?>" href="<?= base_url('inputteks') ?>">
                            <i class="fas fa-keyboard"></i> Input Teks
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container-fluid px-4">
            <div class="row">
                <div class="col-lg-4">
                    <div class="footer-brand">
                        <i class="fas fa-brain"></i>
                        <h5>Sentiment Analysis</h5>
                    </div>
                    <p>Analisis sentimen menggunakan machine learning untuk klasifikasi teks bahasa Indonesia.</p>
                </div>
                <div class="col-lg-4">
                    <h5>Menu</h5>
                    <ul class="footer-links">
                        <li><a href="<?= base_url() ?>">Home</a></li>
                        <li><a href="<?= base_url('dataset') ?>">Dataset</a></li>
                        <li><a href="<?= base_url('preprocessing') ?>">Preprocessing</a></li>
                        <li><a href="<?= base_url('klasifikasi') ?>">Klasifikasi</a></li>
                        <li><a href="<?= base_url('visualisasi') ?>">Visualisasi</a></li>
                        <li><a href="<?= base_url('input_teks') ?>">Input Teks</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5>Kontak</h5>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:contact@example.com">fahmifiddin@gmail.com</a>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <a href="tel:+1234567890">085156718890</a>
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Pasir Jaya, Kota Tangerang, Indonesia</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Sentiment Analysis. All rights reserved.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-github"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Initialize AOS -->
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
    
    <!-- Page Specific Scripts -->
    <?= $this->renderSection('scripts') ?>
</body>
</html> 