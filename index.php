<?php
session_start();
require_once 'includes/helper.php';
require_once 'config/database.php';

// Fetch featured products
$stmt = $pdo->query("SELECT p.*, c.name as category_name 
                     FROM products p 
                     LEFT JOIN categories c ON p.category_id = c.id 
                     WHERE p.stock > 0 
                     ORDER BY p.created_at DESC LIMIT 8");
$featured_products = $stmt->fetchAll();

include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="container">
    <div class="card mb-5">
        <div class="card-body p-5 text-center">
            <h1 class="display-4 mb-4">Selamat datang di Toko Pojok Lokal Kami</h1>
            <p class="lead mb-4">Temukan produk menakjubkan dengan harga terbaik. Belanja sekarang dan nikmati penawaran eksklusif!</p>
            <a href="products.php" class="btn btn-primary btn-lg">Jelajahi Produk</a>
        </div>
    </div>

    <!-- Featured Products -->
    <h2 class="mb-4">Produk Unggulan</h2>
    <div class="row g-4">
        <?php foreach($featured_products as $product): ?>
        <div class="col-md-3">
            <div class="card product-card">
                <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                     class="card-img-top" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>">
                <div class="card-body">
                    <span class="badge bg-primary mb-2"><?php echo htmlspecialchars($product['category_name']); ?></span>
                    <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                    <p class="card-text text-muted"><?php echo substr(htmlspecialchars($product['description']), 0, 100) . '...'; ?></p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="h5 mb-0">Rp<?php echo number_format($product['price'], 2); ?></span>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">Details</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Categories Section -->
    <h2 class="mb-4 mt-5">Belanja berdasarkan Kategori</h2>
    <div class="row g-4">
        <?php
        $stmt = $pdo->query("SELECT * FROM categories LIMIT 4");
        while($category = $stmt->fetch()):
        ?>
        <div class="col-md-3">
            <div class="card text-center h-100">
                <div class="card-body d-flex flex-column justify-content-center">
                    <i class="fas fa-tag fa-3x text-primary mb-3"></i>
                    <h5 class="card-title"><?php echo htmlspecialchars($category['name']); ?></h5>
                    <p class="card-text text-muted"><?php echo htmlspecialchars($category['description']); ?></p>
                    <a href="category.php?id=<?php echo $category['id']; ?>" class="btn btn-outline-primary mt-auto">Browse Category</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <!-- Features Section -->
    <div class="row mt-5 g-4">
        <div class="col-md-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-truck fa-3x text-primary mb-3"></i>
                    <h5>Pengiriman Gratis</h5>
                    <p class="text-muted">Pada pesanan di atas Rp200.000</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-undo fa-3x text-primary mb-3"></i>
                    <h5>Pengembalian Mudah</h5>
                    <p class="text-muted">Kebijakan pengembalian 30 hari</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-lock fa-3x text-primary mb-3"></i>
                    <h5>Pembayaran Aman</h5>
                    <p class="text-muted">Pembayaran aman 100%</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>