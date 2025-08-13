<?php
include 'includes/admin_header.php';
require_once '../includes/helper.php';

if (!isset($_GET['id'])) {
    header('Location: products.php');
    exit;
}

$product_id = (int)$_GET['id'];

// Get product data
$stmt = $pdo->prepare("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.id = ?
");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: products.php');
    exit;
}

// Get all categories for dropdown
$stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = (float)$_POST['price'];
        $stock = (int)$_POST['stock'];
        $category_id = (int)$_POST['category_id'];
        $status = $_POST['status'];

        // Validate input
        if (empty($name) || $price <= 0 || $stock < 0) {
            throw new Exception("Please fill all required fields correctly");
        }

        $pdo->beginTransaction();

        // Handle image upload
        $image_path = $product['image']; // Keep existing image by default
        if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $filename = $_FILES['image']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (!in_array($ext, $allowed)) {
                throw new Exception("Invalid image format. Allowed: " . implode(', ', $allowed));
            }

            // Generate unique filename
            $new_filename = uniqid() . "." . $ext;
            $upload_path = "../uploads/products/" . $new_filename;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                throw new Exception("Failed to upload image");
            }

            $image_path = "uploads/products/" . $new_filename;

            // Delete old image if exists and different
            if ($product['image'] && $product['image'] !== $image_path) {
                $old_path = "../" . $product['image'];
                if (file_exists($old_path)) {
                    unlink($old_path);
                }
            }
        }

        // Update product
        $stmt = $pdo->prepare("
            UPDATE products 
            SET name = ?, 
                description = ?, 
                price = ?, 
                stock = ?, 
                category_id = ?, 
                status = ?, 
                image = ?,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = ?
        ");

        $stmt->execute([
            $name,
            $description,
            $price,
            $stock,
            $category_id,
            $status,
            $image_path,
            $product_id
        ]);

        $pdo->commit();
        $success = "Product updated successfully!";

        // Refresh product data
        $stmt = $pdo->prepare("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.id = ?
        ");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

    } catch (Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}
?>

<div class="container-fluid p-4">
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit Product</h5>
                    <a href="products.php" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Back to Products
                    </a>
                </div>
                <div class="card-body">
                    <?php if (isset($success)): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Current Image</label>
                            <div class="col-sm-9">
                                <?php if ($product['image']): ?>
                                    <img src="../<?php echo htmlspecialchars($product['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                                         class="img-thumbnail" style="max-height: 200px;">
                                <?php else: ?>
                                    <p class="text-muted">No image</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">New Image</label>
                            <div class="col-sm-9">
                                <input type="file" class="form-control" name="image" accept="image/*">
                                <small class="text-muted">Leave empty to keep current image</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="name" 
                                       value="<?php echo htmlspecialchars($product['name']); ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Description</label>
                            <div class="col-sm-9">
                                <textarea class="form-control" name="description" rows="4"><?php 
                                    echo htmlspecialchars($product['description']); 
                                ?></textarea>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Category</label>
                            <div class="col-sm-9">
                                <select class="form-select" name="category_id" required>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>" 
                                            <?php echo $category['id'] == $product['category_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($category['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Price</label>
                            <div class="col-sm-9">
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" 
                                        class="form-control currency-input" 
                                        name="price" 
                                        value="<?php echo isset($product['price']) && $product['price'] !== null ? 
                                                number_format($product['price'], 2, ',', '.') : 
                                                '0,00'; ?>" 
                                        required>
                                </div>
                                <small class="text-muted">Format: 349.000,00</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Stock</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" name="stock" 
                                       value="<?php echo $product['stock']; ?>" min="0" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Status</label>
                            <div class="col-sm-9">
                                <select class="form-select" name="status" required>
                                    <option value="active" <?php echo $product['status'] === 'active' ? 'selected' : ''; ?>>
                                        Active
                                    </option>
                                    <option value="inactive" <?php echo $product['status'] === 'inactive' ? 'selected' : ''; ?>>
                                        Inactive
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-9 offset-sm-3">
                                <button type="submit" class="btn btn-primary">Update Product</button>
                                <a href="products.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Product Statistics -->
            <div class="card mb-4">
    <div class="card-body">
        <h6 class="card-title">Product Statistics</h6>
        
        <?php
        // Get order statistics for this product
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(DISTINCT oi.order_id) as total_orders,
                COALESCE(SUM(oi.quantity), 0) as total_units_sold,
                COALESCE(SUM(oi.quantity * COALESCE(oi.price, 0)), 0) as total_revenue
            FROM order_items oi
            JOIN orders o ON oi.order_id = o.id
            WHERE oi.product_id = ? AND o.status != 'cancelled'
        ");
        $stmt->execute([$product_id]);
        $stats = $stmt->fetch();
        ?>

        <div class="mb-3">
            <small class="text-muted d-block">Total Orders:</small>
            <strong><?php echo number_format($stats['total_orders'] ?? 0); ?></strong>
        </div>

        <div class="mb-3">
            <small class="text-muted d-block">Units Sold:</small>
            <strong><?php echo number_format($stats['total_units_sold'] ?? 0); ?></strong>
        </div>

        <div class="mb-3">
            <small class="text-muted d-block">Total Revenue:</small>
            <strong><?php echo formatRupiah($stats['total_revenue'] ?? 0); ?></strong>
        </div>

        <div class="mb-3">
            <small class="text-muted d-block">Current Stock:</small>
            <strong><?php echo number_format($product['stock'] ?? 0); ?> units</strong>
        </div>

        <div>
            <small class="text-muted d-block">Last Updated:</small>
            <strong><?php echo isset($product['updated_at']) ? 
                    date('Y-m-d H:i:s', strtotime($product['updated_at'])) : 
                    'Never'; ?></strong>
        </div>
    </div>
</div>
        </div>
    </div>
</div>

<script>
// Preview image before upload
document.querySelector('input[type="file"]').addEventListener('change', function(e) {
    if (e.target.files && e.target.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.querySelector('.img-thumbnail').src = e.target.result;
        }
        reader.readAsDataURL(e.target.files[0]);
    }
});

// Confirm before leaving if form has changes
let formChanged = false;
document.querySelector('form').addEventListener('change', function() {
    formChanged = true;
});

window.addEventListener('beforeunload', function(e) {
    if (formChanged) {
        e.preventDefault();
        e.returnValue = '';
    }
});
</script>

<?php include 'includes/admin_footer.php'; ?>