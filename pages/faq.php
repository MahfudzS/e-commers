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
                    <h1 class="text-center mb-5">Pertanyaan yang Sering Diajukan</h1>

                    <div class="accordion" id="faqAccordion">
                        <!-- Ordering -->
                        <div class="mb-4">
                            <h4 class="mb-3">Ordering</h4>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                        Bagaimana cara saya melakukan pemesanan?
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Untuk melakukan pemesanan, cukup ikuti langkah-langkah berikut:
                                        <ol>
                                            <li>Telusuri produk kami dan tambahkan barang ke keranjang belanja Anda</li>
                                            <li>Klik ikon keranjang untuk meninjau pesanan Anda</li>
                                            <li>Lanjutkan ke proses pembayaran</li>
                                            <li>Isi informasi pengiriman dan pembayaran Anda</li>
                                            <li>Konfirmasi pesanan Anda</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                        Metode pembayaran apa yang Anda terima?
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                       Kami menerima berbagai metode pembayaran termasuk: 
                                       <ul>
                                        <li>Kartu Kredit/Debit</li>
                                        <li>Transfer Bank</li>
                                        <li>Dompet Digital (OVO, GoPay, DANA)</li>
                                        <li>COD (Cash on Delivery)</li>
                                    </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Shipping -->
                        <div class="mb-4">
                            <h4 class="mb-3">Pengiriman</h4>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                        Berapa lama waktu yang dibutuhkan untuk menerima pesanan saya?
                                    </button>
                                </h2>
                                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Waktu pengiriman bervariasi tergantung lokasi Anda:
                                        <ul>
                                            <li>Dalam kota: 1-2 hari kerja</li>
                                            <li>Kota lain: 3-5 hari kerja</li>
                                            <li>Daerah terpencil: 5-7 hari kerja</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                        Apakah Anda mengirim ke luar negeri?
                                    </button>
                                </h2>
                                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                       Saat ini, kami hanya mengirim dalam Indonesia. Kami sedang bekerja untuk memperluas pilihan pengiriman kami untuk melayani pelanggan internasional di masa depan.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Returns & Refunds -->
                        <div class="mb-4">
                            <h4 class="mb-3">Pengembalian & Pengembalian Dana</h4>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                        Apa kebijakan pengembalian Anda?
                                    </button>
                                </h2>
                                <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Kami menerima pengembalian dalam waktu 14 hari setelah pengiriman jika:
                                        <ul>
                                            <li>Barang tidak digunakan dan dalam kondisi asli</li>
                                            <li>Pengemasan asli tidak rusak</li>
                                            <li>Anda memiliki kuitansi asli</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                        Bagaimana cara saya meminta pengembalian dana?
                                    </button>
                                </h2>
                                <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Untuk meminta pengembalian dana:
                                        <ol>
                                            <li>Masuk ke akun Anda</li>
                                            <li>Pergi ke Riwayat Pesanan</li>
                                            <li>Pilih pesanan</li>
                                            <li>Klik "Minta Pengembalian Dana"</li>
                                            <li>Isi formulir pengembalian dana</li>
                                        </ol>
                                        Pengembalian dana biasanya diproses dalam waktu 5-7 hari kerja.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <h5>Masih ada pertanyaan?</h5>
                        <p>Hubungi tim layanan pelanggan kami</p>
                        <a href="contact.php" class="btn btn-primary">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>