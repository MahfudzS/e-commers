<?php
session_start();
require_once 'config/database.php';
require_once 'includes/helper.php';

// Get category ID from URL
$category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get category details
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$category_id]);
$category = $stmt->fetch();

if (!$category) {
    header("Location: index.php");
    exit;
}

// Pastikan key 'name' dan 'description' ada dan tidak null
$category_name = isset($category['name']) ? htmlspecialchars($category['name']) : 'Unknown Category';
$category_description = isset($category['description']) ? htmlspecialchars($category['description']) : '';

// Pagination setup
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12; // Products per page
$offset = ($page - 1) * $limit;

// Get total products in this category
$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM products 
    WHERE category_id = ? AND stock > 0 AND status = 'active'
");
$stmt->execute([$category_id]);
$total_products = $stmt->fetchColumn();

// Calculate total pages
$total_pages = ceil($total_products / $limit);

// Get products for current page - PERBAIKAN QUERY
$stmt = $pdo->prepare("
    SELECT p.*, 
           COALESCE(ROUND(AVG(r.rating), 1), 0) as average_rating,
           COUNT(r.id) as review_count
    FROM products p
    LEFT JOIN reviews r ON p.id = r.product_id
    WHERE p.category_id = ? 
    AND p.stock > 0 
    AND p.status = 'active'
    GROUP BY p.id
    ORDER BY p.created_at DESC
    LIMIT ?, ?
");

// Bind parameters dengan tipe data yang benar
$stmt->bindParam(1, $category_id, PDO::PARAM_INT);
$stmt->bindParam(2, $offset, PDO::PARAM_INT);
$stmt->bindParam(3, $limit, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container my-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                <?php echo $category_name; ?>
            </li>
        </ol>
    </nav>

    <h2 class="mb-4"><?php echo $category_name; ?></h2>
    
    <?php if (!empty($category_description)): ?>
    <p class="text-muted mb-4"><?php echo $category_description; ?></p>
    <?php endif; ?>

    <?php if (empty($products)): ?>
        <div class="text-center py-5">
            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
            <p class="text-muted">No products found in this category</p>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            <?php foreach ($products as $product): ?>
            <div class="col">
                <div class="card h-100">
                    <?php if (!empty($product['image'])): ?>
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                         class="card-img-top" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         style="height: 200px; object-fit: cover;">
                    <?php endif; ?>
                    
                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="product.php?id=<?php echo $product['id']; ?>" 
                               class="text-decoration-none text-dark">
                                <?php echo htmlspecialchars($product['name']); ?>
                            </a>
                        </h5>
                        
                        <p class="card-text text-primary mb-2">
                            <?php echo formatRupiah($product['price']); ?>
                        </p>
                        
                        <div class="mb-2">
                            <div class="d-flex align-items-center">
                                <div class="text-warning me-2">
                                    <?php
                                    $rating = round($product['average_rating']);
                                    for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= $rating) {
                                            echo '<i class="fas fa-star"></i>';
                                        } else {
                                            echo '<i class="far fa-star"></i>';
                                        }
                                    }
                                    ?>
                                </div>
                                <small class="text-muted">
                                    (<?php echo $product['review_count']; ?> reviews)
                                </small>
                            </div>
                        </div>
                        
                        <p class="card-text small text-muted mb-2">
                            Stock: <?php echo $product['stock']; ?> units
                        </p>
                        
                        <form action="cart.php" method="POST" class="d-grid">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart" 
                                    class="btn btn-outline-primary"
                                    <?php echo $product['stock'] < 1 ? 'disabled' : ''; ?>>
                                <?php echo $product['stock'] < 1 ? 'Out of Stock' : 'Add to Cart'; ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?id=<?php echo $category_id; ?>&page=<?php echo ($page - 1); ?>">
                        Previous
                    </a>
                </li>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                    <a class="page-link" href="?id=<?php echo $category_id; ?>&page=<?php echo $i; ?>">
                        <?php echo $i; ?>
                    </a>
                </li>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                <li class="page-item">
                    <a class="page-link" href="?id=<?php echo $category_id; ?>&page=<?php echo ($page + 1); ?>">
                        Next
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>