    </div> <!-- End of main-content -->
    <?php
        // Determine if we're in the pages directory
        $in_pages = strpos($_SERVER['PHP_SELF'], '/pages/') !== false;
        $base_url = $in_pages ? '../' : '';
        ?>
    <footer class="bg-white py-4 mt-auto">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="mb-3 text-primary">
                        <div class="footer-logo">
                            <img src="<?php echo $base_url; ?>assets/images/logo/Pojok_Lokal.png" alt="Store Logo" class="img-fluid">Pojok Lokal
                        </div>
                    </h5>
                    <p class="text-muted">Destinasi belanja online tepercaya Anda untuk produk berkualitas dan layanan yang excellent.</p>
                    <div class="social-links">
                        <a href="#" class="text-secondary me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-secondary me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-secondary me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-secondary"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-md-2 mb-4 mb-md-0">
                    <h6 class="mb-3">Quick Links</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><a href="<?php echo $base_url; ?>pages/about.php" class="text-decoration-none text-secondary">About Us</a></li>
                        <li class="mb-2"><a href="<?php echo $base_url; ?>pages/contact.php" class="text-decoration-none text-secondary">Contact</a></li>
                        <li class="mb-2"><a href="<?php echo $base_url; ?>pages/faq.php" class="text-decoration-none text-secondary">FAQ</a></li>
                        <li class="mb-2"><a href="<?php echo $base_url; ?>pages/privacy.php" class="text-decoration-none text-secondary">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4 mb-md-0">
                    <h6 class="mb-3">Categories</h6>
                    <ul class="list-unstyled mb-0">
                        <?php
                        $stmt = $pdo->query("SELECT * FROM categories LIMIT 4");
                        while($category = $stmt->fetch()):
                        ?>
                        <li class="mb-2">
                            <a href="category.php?id=<?php echo $category['id']; ?>" class="text-decoration-none text-secondary">
                                <?php echo htmlspecialchars($category['name']); ?>
                            </a>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="mb-3">Contact Info</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2 text-secondary"><i class="fas fa-phone me-2"></i>+1234567890</li>
                        <li class="mb-2 text-secondary"><i class="fas fa-envelope me-2"></i>info@pojoklokal.com</li>
                        <li class="text-secondary"><i class="fas fa-map-marker-alt me-2"></i>123 Street, City, Country</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center text-secondary">
                <small>&copy; <?php echo date('Y'); ?> Toko Pojok Lokal. Semua hak dilindungi.</small>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>