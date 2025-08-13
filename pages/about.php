<?php
session_start();
require_once '../config/database.php';
require_once '../includes/helper.php';
include '../includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    <h1 class="text-center mb-4">About Us</h1>
                    
                    <div class="row mb-5">
                        <div class="col-md-6">
                            <img src="../assets/images/CIMG3206.JPG" alt="Our Store" class="img-fluid rounded">
                        </div>
                        <div class="col-md-6">
                            <h3>Histori Kami</h3>
                            <p>Selamat datang di Pojok Lokal, sumber utama Anda untuk semua hal tentang Fashion, Elektronik, Kesehatan & Kecantikan, Kebutuhan Rumah Tangga, Ibu, Bayi, & Anak. Kami berkomitmen untuk memberikan yang terbaik dari [produk], dengan penekanan pada [kualitas unik toko].</p>
                            
                            <p>Didirikan pada tahun 2025 oleh Moh. Sahal, Pojok Lokal telah mengalami banyak perkembangan sejak awalnya di [lokasi awal]. Ketika Moh. Sahal pertama kali memulai, hasrat mereka untuk [hasrat] mendorong mereka untuk [tindakan] sehingga Pojok Lokal dapat menawarkan Anda produk yang berkualitas.</p>
                        </div>
                    </div>

                    <div class="row mb-5">
                        <div class="col-md-12">
                            <h3 class="text-center mb-4">Our Values</h3>
                            <div class="row text-center">
                                <div class="col-md-4 mb-4">
                                    <div class="p-4 h-100 border rounded">
                                        <i class="fas fa-heart fa-2x text-primary mb-3"></i>
                                        <h5>Quality</h5>
                                        <p class="mb-0">Kami memastikan hanya produk berkualitas tinggi yang sampai kepada pelanggan kami.</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <div class="p-4 h-100 border rounded">
                                        <i class="fas fa-handshake fa-2x text-primary mb-3"></i>
                                        <h5>Trust</h5>
                                        <p class="mb-0">Membangun hubungan jangka panjang melalui kepercayaan dan transparansi.</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <div class="p-4 h-100 border rounded">
                                        <i class="fas fa-star fa-2x text-primary mb-3"></i>
                                        <h5>Service</h5>
                                        <p class="mb-0">Memberikan layanan pelanggan yang luar biasa di setiap langkah.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mb-5">
                        <h3 class="mb-4">Our Team</h3>
                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <img src="../assets/images/team1.jpg" alt="Team Member" class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                                <h5>Moh. Sahal</h5>
                                <p class="text-muted">Founder & CEO</p>
                            </div>
                            <div class="col-md-4 mb-4">
                                <img src="../assets/images/team2.jpg" alt="Team Member" class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                                <h5>Jane Smith</h5>
                                <p class="text-muted">Operations Manager</p>
                            </div>
                            <div class="col-md-4 mb-4">
                                <img src="../assets/images/team3.jpg" alt="Team Member" class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                                <h5>Mike Johnson</h5>
                                <p class="text-muted">Customer Service Lead</p>
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        <h3 class="mb-4">Visit Our Store</h3>
                        <p><i class="fas fa-map-marker-alt text-primary"></i> 123 Store Street, City, Country</p>
                        <p><i class="fas fa-phone text-primary"></i> (0325)424400</p>
                        <p><i class="fas fa-envelope text-primary"></i> contact@store.com</p>
                        
                        <div class="mt-4">
                            <h5>Business Hours</h5>
                            <p class="mb-1">Monday - Friday: 9:00 AM - 8:00 PM</p>
                            <p class="mb-1">Saturday: 10:00 AM - 6:00 PM</p>
                            <p>Sunday: Closed</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>