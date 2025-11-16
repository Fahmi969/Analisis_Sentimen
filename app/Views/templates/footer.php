    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="footer-brand">
                        <i class="fas fa-chart-line"></i>
                        <h5>Sentiment Analysis</h5>
                    </div>
                    <p>Aplikasi analisis sentimen menggunakan metode machine learning untuk menganalisis opini dan emosi dari teks.</p>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                    <h5>Menu</h5>
                    <ul class="footer-links">
                        <li>
                            <a href="<?= base_url('home') ?>">
                                <i class="fas fa-chevron-right"></i> Beranda
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('dataset') ?>">
                                <i class="fas fa-chevron-right"></i> Dataset
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('preprocessing') ?>">
                                <i class="fas fa-chevron-right"></i> Preprocessing
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('klasifikasi') ?>">
                                <i class="fas fa-chevron-right"></i> Klasifikasi
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('visualisasi') ?>">
                                <i class="fas fa-chevron-right"></i> Visualisasi
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('inputteks') ?>">
                                <i class="fas fa-chevron-right"></i> Input Teks
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h5>Kontak</h5>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:contact@sentimentapp.com">contact@sentimentapp.com</a>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <a href="tel:+6281234567890">+62 812-3456-7890</a>
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Jl. Contoh No. 123, Kota, Indonesia</span>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5>Ikuti Kami</h5>
                    <div class="social-links">
                        <a href="#" target="_blank" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" target="_blank" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" target="_blank" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" target="_blank" title="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" target="_blank" title="GitHub">
                            <i class="fab fa-github"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Sentiment Analysis App. All rights reserved.</p>
                <div class="social-links">
                    <a href="#" title="Terms of Service">Terms</a>
                    <a href="#" title="Privacy Policy">Privacy</a>
                    <a href="#" title="Contact Us">Contact</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Font Awesome -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Add smooth scrolling to all links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Add fade-in animation to elements with data-aos attribute
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('[data-aos]').forEach(element => {
                element.classList.add('fade-in');
            });
        });
    </script>
</body>
</html>