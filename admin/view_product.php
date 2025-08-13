<?php
require_once '../config/database.php';
require_once '../includes/helper.php';

if (!isset($_GET['id'])) {
    echo 'Product ID not provided';
    exit;
}

$product_id = (int)$_GET['id'];

// Get product details with category name and ratings
$stmt = $pdo->prepare("
    SELECT p.*, c.name as category_name,
           COALESCE(AVG(r.rating), 0) as average_rating,
           COUNT(DISTINCT r.id) as total_reviews
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN reviews r ON p.id = r.product_id
    WHERE p.id = ?
    GROUP BY p.id
");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    echo 'Product not found';
    exit;
}

// Get sales statistics
$stmt = $pdo->prepare("
    SELECT 
        COUNT(DISTINCT o.id) as total_orders,
        COALESCE(SUM(oi.quantity), 0) as total_units_sold,
        COALESCE(SUM(oi.quantity * oi.price), 0) as total_revenue
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    WHERE oi.product_id = ? AND o.status != 'cancelled'
");
$stmt->execute([$product_id]);
$stats = $stmt->fetch();

// Get latest reviews
$stmt = $pdo->prepare("
    SELECT r.*, u.username
    FROM reviews r
    JOIN users u ON r.user_id = u.id
    WHERE r.product_id = ?
    ORDER BY r.created_at DESC
    LIMIT 3
");
$stmt->execute([$product_id]);
$latest_reviews = $stmt->fetchAll();
?>

<div class="row">
    <!-- Product Basic Info -->
    <div class="col-md-5">
        <?php if ($product['image']): ?>
            <img src="../<?php echo htmlspecialchars($product['image']); ?>" 
                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                 class="img-fluid rounded mb-3">
        <?php else: ?>
            <div class="bg-light d-flex align-items-center justify-content-center rounded mb-3" 
                 style="height: 200px;">
                <i class="fas fa-image fa-3x text-muted"></i>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="col-md-7">
        <h4><?php echo htmlspecialchars($product['name']); ?></h4>
        <p class="text-muted mb-2">Category: <?php echo htmlspecialchars($product['category_name']); ?></p>
        
        <div class="d-flex align-items-center mb-2">
            <div class="text-warning me-2">
                <?php
                $rating = round($product['average_rating']);
                for ($i = 1; $i <= 5; $i++) {
                    echo $i <= $rating ? 
                        '<i class="fas fa-star"></i>' : 
                        '<i class="far fa-star"></i>';
                }
                ?>
            </div>
            <span class="text-muted">(<?php echo number_format($product['total_reviews']); ?> reviews)</span>
        </div>

        <h5 class="text-primary mb-3"><?php echo formatRupiah($product['price']); ?></h5>
        
        <div class="mb-3">
            <span class="badge bg-<?php echo $product['stock'] > 0 ? 'success' : 'danger'; ?>">
                <?php echo number_format($product['stock']); ?> units in stock
            </span>
        </div>

        <div class="mb-4">
            <h6>Description:</h6>
            <p class="text-muted"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        </div>
    </div>
</div>

<hr>

<!-- Statistics Row -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="text-center">
            <h6 class="text-muted">Total Orders</h6>
            <h4><?php echo number_format($stats['total_orders']); ?></h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="text-center">
            <h6 class="text-muted">Units Sold</h6>
            <h4><?php echo number_format($stats['total_units_sold']); ?></h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="text-center">
            <h6 class="text-muted">Total Revenue</h6>
            <h4><?php echo formatRupiah($stats['total_revenue']); ?></h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="text-center">
            <h6 class="text-muted">Average Rating</h6>
            <h4><?php echo number_format($product['average_rating'], 1); ?></h4>
        </div>
    </div>
</div>

<!-- Latest Reviews -->
<?php if (!empty($latest_reviews)): ?>
<div class="mt-4">
    <h6 class="mb-3">Latest Reviews</h6>
    <?php foreach ($latest_reviews as $review): ?>
    <div class="mb-3 pb-2 border-bottom">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                <strong><?php echo htmlspecialchars($review['username']); ?></strong>
                <div class="text-warning">
                    <?php
                    for ($i = 1; $i <= 5; $i++) {
                        echo $i <= $review['rating'] ? 
                            '<i class="fas fa-star"></i>' : 
                            '<i class="far fa-star"></i>';
                    }
                    ?>
                </div>
            </div>
            <small class="text-muted">
                <?php echo date('M d, Y', strtotime($review['created_at'])); ?>
            </small>
        </div>
        <p class="mb-0 text-muted"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Additional Info -->
<div class="row mt-4">
    <div class="col-md-6">
        <small class="text-muted d-block">Created At:</small>
        <strong><?php echo date('Y-m-d H:i:s', strtotime($product['created_at'])); ?></strong>
    </div>
    <div class="col-md-6">
        <small class="text-muted d-block">Last Updated:</small>
        <strong><?php echo date('Y-m-d H:i:s', strtotime($product['updated_at'])); ?></strong>
    </div>
</div>

<div class="modal-footer mt-4">
    <a href="edit_product.php?id=<?php echo $product_id; ?>" class="btn btn-primary">
        <i class="fas fa-edit"></i> Edit Product
    </a>
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
</div>