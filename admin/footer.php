<style>
    .footer-section {
        background-color: #FDF5E6;
        color: #6c757d;
        border-top: 1px solid #E8DAB2;
    }
    .footer-title {
        color: #495057;
        font-weight: 600;
        margin-bottom: 1rem;
    }
    .footer-link {
        color: #6c757d;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .footer-link:hover {
        color: #495057;
    }
    .social-icon {
        width: 40px;
        height: 40px;
        background-color: #F0E8D2;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 0.5rem;
        transition: background-color 0.3s ease, transform 0.3s ease;
    }
    .social-icon:hover {
        background-color: #E8DAB2;
        transform: translateY(-2px);
    }
    .contact-item {
        display: flex;
        align-items: center;
        margin-bottom: 0.5rem;
    }
    .contact-icon {
        width: 20px;
        height: 20px;
        margin-right: 0.75rem;
        color: #495057;
    }
    .copyright {
        background-color: #FDF5E6;
        border-top: 1px solid #E8DAB2;
        padding: 1rem 0;
        text-align: center;
    }
</style>

<footer class="footer-section">
    <div class="container py-5">
        <div class="row">

            <!-- Deskripsi Sistem -->
            <div class="col-lg-4 col-md-6 mb-4">
                <h5 class="footer-title">
                    <i class="fas fa-utensils me-2"></i>Sistem Penjualan Makanan
                </h5>
                <p class="text-muted mb-4">
                    Sistem informasi penjualan makanan untuk mengelola data menu, pembeli,
                    dan transaksi penjualan secara cepat, akurat, dan efisien.
                </p>
            </div>

            <!-- Menu Utama -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="footer-title">Menu Utama</h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="index.php" class="footer-link">
                            <i class="fas fa-chevron-right me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="user.php" class="footer-link">
                            <i class="fas fa-chevron-right me-2"></i>Data User
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="makanan.php" class="footer-link">
                            <i class="fas fa-chevron-right me-2"></i>Data Barang
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="penjualan.php" class="footer-link">
                            <i class="fas fa-chevron-right me-2"></i>Penjualan
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Data Sistem -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h6 class="footer-title">Data Sistem</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-database me-2"></i>Tabel User</li>
                    <li class="mb-2"><i class="fas fa-database me-2"></i>Tabel Barang</li>
                    <li class="mb-2"><i class="fas fa-database me-2"></i>Tabel Penjualan</li>
                </ul>
            </div>

            <!-- Kontak -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h6 class="footer-title">Hubungi Kami</h6>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt contact-icon"></i>
                    <span>Jl. Kuliner Nusantara No. 12, Bandung</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone contact-icon"></i>
                    <span>+62 812-3456-7890</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope contact-icon"></i>
                    <span>support@penjualanmakanan.co.id</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-clock contact-icon"></i>
                    <span>Setiap Hari (08.00 – 22.00)</span>
                </div>
            </div>

        </div>
    </div>

    <!-- Copyright -->
    <div class="copyright">
        <div class="container">
            <p class="text-muted mb-0">
                &copy; 2025 Sistem Penjualan Makanan. Semua Hak Dilindungi.
            </p>
        </div>
    </div>
</footer>
