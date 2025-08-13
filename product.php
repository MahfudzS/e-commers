<?php
session_start();
require_once 'includes/helper.php';
require_once 'config/database.php';

if(!isset($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name 
                       FROM products p 
                       LEFT JOIN categories c ON p.category_id = c.id 
                       WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if(!$product) {
    header("Location: products.php");
    exit;
}

// Get reviews
$stmt = $pdo->prepare("SELECT r.*, u.username 
                       FROM reviews r 
                       JOIN users u ON r.user_id = u.id 
                       WHERE r.product_id = ? 
                       ORDER BY r.created_at DESC");
$stmt->execute([$id]);
$reviews = $stmt->fetchAll();

// Calculate average rating
$avg_rating = 0;
if(count($reviews) > 0) {
    $total_rating = array_sum(array_column($reviews, 'rating'));
    $avg_rating = round($total_rating / count($reviews), 1);
}

// Handle add to cart
if(isset($_POST['add_to_cart']) && isset($_SESSION['user_id'])) {
    $quantity = (int)$_POST['quantity'];
    if($quantity > 0 && $quantity <= $product['stock']) {
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)
                              ON DUPLICATE KEY UPDATE quantity = quantity + ?");
        $stmt->execute([$_SESSION['user_id'], $id, $quantity, $quantity]);
        header("Location: product.php?id=$id&added=1");
        exit;
    }
}

include 'includes/header.php';
?>

<div class="container mt-4">
    <?php if(isset($_GET['added'])): ?>
    <div class="alert alert-success">Product added to cart successfully!</div>
    <?php endif; ?>

    <div class="row">
        <!-- Product Image -->
        <div class="col-md-6">
            <img src="<?php echo htmlspecialchars($product['image']); ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>

        <!-- Product Details -->
        <div class="col-md-6">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <p class="text-muted">Category: <?php echo htmlspecialchars($product['category_name']); ?></p>
            
            <div class="mb-3">
                <span class="h4"><?php echo formatRupiah($product['price']); ?></span>
                <?php if($product['stock'] > 0): ?>
                    <span class="badge bg-success ms-2">In Stock</span>
                <?php else: ?>
                    <span class="badge bg-danger ms-2">Out of Stock</span>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <div class="rating">
                    <?php for($i = 1; $i <= 5; $i++): ?>
                        <i class="fas fa-star <?php echo $i <= $avg_rating ? 'text-warning' : 'text-muted'; ?>"></i>
                    <?php endfor; ?>
                    <span class="ms-2"><?php echo $avg_rating; ?> (<?php echo count($reviews); ?> reviews)</span>
                </div>
            </div>

            <p class="mb-4"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

            <?php if($product['stock'] > 0 && isset($_SESSION['user_id'])): ?>
            <form method="POST" class="mb-4">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <input type="number" class="form-control" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                    </div>
                    <div class="col-auto">
                        <button type="submit" name="add_to_cart" class="btn btn-primary">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </form>
            <?php elseif(!isset($_SESSION['user_id'])): ?>
            <div class="alert alert-info">Please <a href="login.php">login</a> to add items to cart.</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="row mt-5">
        <div class="col-md-8">
            <h3>Customer Reviews</h3>
            <?php foreach($reviews as $review): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h6 class="card-subtitle mb-2 text-muted"><?php echo htmlspecialchars($review['username']); ?></h6>
                        <small class="text-muted"><?php echo date('M d, Y', strtotime($review['created_at'])); ?></small>
                    </div>
                    <div class="mb-2">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star <?php echo $i <= $review['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="card-text"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>