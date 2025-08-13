<?php
session_start();
require_once 'includes/helper.php';
require_once 'config/database.php';

// Fetch all categories
$stmt = $pdo->query("
    SELECT c.*, COUNT(p.id) as product_count 
    FROM categories c 
    LEFT JOIN products p ON c.id = p.category_id 
    GROUP BY c.id 
    ORDER BY c.name");
$categories = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container">
    <!-- Page Header -->
    <div class="card mb-5">
        <div class="card-body p-5 text-center">
            <h1 class="display-4 mb-4">Kategori</h1>
            <p class="lead">Jelajahi berbagai kategori produk kami yang luas</p>
        </div>
    </div>

    <!-- Categories Grid -->
    <div class="row g-4">
        <?php foreach($categories as $category): ?>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center p-4">
                    <!-- Category Icon -->
                    <div class="category-icon mb-3">
                        <i class="fas fa-tag fa-3x text-primary"></i>
                    </div>
                    
                    <!-- Category Name -->
                    <h3 class="card-title h4"><?php echo htmlspecialchars($category['name']); ?></h3>
                    
                    <!-- Product Count -->
                    <p class="text-muted mb-3">
                        <?php echo $category['product_count']; ?> Products
                    </p>
                    
                    <!-- Category Description -->
                    <p class="card-text text-muted mb-4">
                        <?php echo htmlspecialchars($category['description']); ?>
                    </p>
                    
                    <!-- View Category Button -->
                    <a href="category.php?id=<?php echo $category['id']; ?>" 
                       class="btn btn-primary">
                        View Products
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- If no categories found -->
    <?php if(empty($categories)): ?>
    <div class="alert alert-info text-center">
        <i class="fas fa-info-circle me-2"></i>
        No categories found.
    </div>
    <?php endif; ?>

    
</div>

<style>
    .category-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto;
        background-color: rgba(0, 123, 255, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .btn-primary {
        border-radius: 20px;
        padding: 8px 25px;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .col-md-4 {
            margin-bottom: 20px;
        }
    }
</style>

<?php include 'includes/footer.php'; ?>