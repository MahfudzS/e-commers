<?php
session_start();
require_once '../config/database.php';
require_once '../includes/helper.php';
include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    <h1 class="text-center mb-4">Privacy Policy</h1>

                    <div class="mb-5">
                        <h4>1. Informasi yang Kami Kumpulkan</h4>
                        <p>Kami mengumpulkan informasi yang Anda berikan langsung kepada kami, termasuk:</p>
                        <ul>
                            <li>Nama dan informasi kontak</li>
                            <li>Alamat penagihan dan pengiriman</li>
                            <li>Informasi pembayaran</li>
                            <li>Riwayat pesanan</li>
                            <li>Komunikasi dengan kami</li>
                        </ul>
                    </div>

                    <div class="mb-5">
                        <h4>2. Bagaimana Kami Menggunakan Informasi Anda</h4>
                        <p>Kami menggunakan informasi yang kami kumpulkan untuk:</p>
                        <ul>
                            <li>Proses pesanan dan pembayaran Anda</li>
                            <li>Berkomunikasi dengan Anda tentang pesanan dan layanan</li>
                            <li>Kirim komunikasi pemasaran (dengan persetujuan Anda)</li>
                            <li>Tingkatkan situs web dan layanan kami</li>
                            <li>Mematuhi kewajiban hukum</li>
                        </ul>
                    </div>

                    <div class="mb-5">
                        <h4>3. Berbagi Informasi</h4>
                        <p>Kami dapat berbagi informasi Anda dengan:</p>
                        <ul>
                            <li>Pemroses pembayaran dan penyedia pengiriman</li>
                            <li>Penyedia layanan yang membantu operasi kami</li>
                            <li>Penegak hukum jika diwajibkan oleh hukum</li>
                        </ul>
                    </div>

                    <div class="mb-5">
                        <h4>4. Keamanan Data</h4
                        <p>Kami menerapkan langkah-langkah teknis dan organisasi yang sesuai untuk melindungi informasi pribadi Anda, termasuk:</p>
                        <ul>
                            <li>Enkripsi data sensitif</li>
                            <li>Server dan jaringan yang aman</li>
                            <li>Penilaian keamanan secara berkala</li>
                            <li>Akses staf yang terbatas ke data pribadi</li>
                        </ul>
                    </div>

                    <div class="mb-5">
                        <h4>5. Hak Anda</h4>
                        <p>Anda memiliki hak untuk:</p>
                        <ul>
                            <li>Akses informasi pribadi Anda</li>
                            <li>Mengoreksi informasi yang tidak akurat</li>
                            <li>Meminta penghapusan informasi Anda</li>
                            <li>Menolak komunikasi pemasaran</li>
                            <li>Mengajukan keluhan kepada otoritas pengawas</li>
                        </ul>
                    </div>

                    <div class="mb-5">
                        <h4>6. Cookie</h4>
                        <p>Kami menggunakan cookie dan teknologi serupa untuk:</p>
                        <ul>
                            <li>Mengingat preferensi Anda</li>
                            <li>Memahami bagaimana Anda menggunakan situs web kami</li>
                            <li>Menyediakan konten dan iklan yang dipersonalisasi</li>
                            <li>Menganalisis kinerja situs web</li>
                        </ul>
                    </div>

                    <div class="mb-5">
                        <h4>7. Privasi Anak-anak</h4>
                        <p>Layanan kami tidak ditujukan untuk anak-anak di bawah usia 13 tahun. Kami tidak dengan sengaja mengumpulkan informasi pribadi dari anak-anak di bawah 13 tahun.</p>
                    </div>

                    <div class="mb-5">
                        <h4>8. Perubahan Kebijakan Ini</h4>
                        <p>Kami dapat memperbarui kebijakan privasi ini dari waktu ke waktu. Kami akan memberitahukan Anda tentang setiap perubahan dengan memposting kebijakan baru di halaman ini.</p>
                    </div>

                    <div class="text-center mt-5">
                        <p>Jika Anda memiliki pertanyaan tentang Kebijakan Privasi ini, silakan hubungi kami:</p>
                        <a href="contact.php" class="btn btn-primary">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>