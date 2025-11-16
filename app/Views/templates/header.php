<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sentiment Analysis App</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/theme.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/navbar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/footer.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/loader.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/home.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/dataset.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/preprocessing.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/klasifikasi.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/visualisasi.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/input_teks.css') ?>">
</head>
<body>
    <!-- Loader Overlay -->
    <div class="loader-overlay">
        <div class="loader-content">
            <div class="loader-spinner"></div>
            <p class="loader-text">Loading</p>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url() ?>">
                <i class="fas fa-chart-line"></i>
                <span>Sentiment Analysis</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'home') !== false ? 'active' : '' ?>" href="<?= base_url('home') ?>">
                            <i class="fas fa-home"></i> Beranda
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
        <div class="container py-4">
            <?php if (isset($title)): ?>
                <div class="page-header mb-4">
                    <h2 class="text-gradient"><?= $title ?></h2>
                    <?php if (isset($subtitle)): ?>
                        <p class="text-muted"><?= $subtitle ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Sentiment Analysis App</h5>
                    <p>Aplikasi analisis sentimen menggunakan machine learning untuk mengklasifikasikan teks berbahasa Indonesia.</p>
                </div>
                <div class="col-md-3">
                    <h5>Menu</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?= base_url('home') ?>">Beranda</a></li>
                        <li><a href="<?= base_url('dataset') ?>">Dataset</a></li>
                        <li><a href="<?= base_url('preprocessing') ?>">Preprocessing</a></li>
                        <li><a href="<?= base_url('klasifikasi') ?>">Klasifikasi</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Fitur</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?= base_url('visualisasi') ?>">Visualisasi</a></li>
                        <li><a href="<?= base_url('inputteks') ?>">Input Teks</a></li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; <?= date('Y') ?> Sentiment Analysis App. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>

    <!-- Custom JS -->
    <script>
        // Show/hide loader
        window.addEventListener('load', function() {
            document.querySelector('.loader-overlay').style.display = 'none';
        });

        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
</body>
</html>