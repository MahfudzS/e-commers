<?php 
include 'includes/admin_header.php';

// Handle product deletion
if(isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: products.php?deleted=1");
    exit;
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;
$offset = ($page - 1) * $records_per_page;

// Get total records for pagination
$stmt = $pdo->query("SELECT COUNT(*) FROM products");
$total_records = $stmt->fetchColumn();
$total_pages = ceil($total_records / $records_per_page);

// Get products with categories
$stmt = $pdo->prepare("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.created_at DESC 
    LIMIT :limit OFFSET :offset
");

$stmt->bindValue(':limit', $records_per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();
?>

<!-- Page header -->
<div class="admin-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Products Management</h3>
        </div>
        <a href="add_product.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Product
        </a>
    </div>

    <?php if(isset($_GET['deleted'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Product has been deleted successfully.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Products table -->
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($products as $product): ?>
                <tr>
                    <td>
                        <?php if(!empty($product['image'])): ?>
                            <img src="<?php echo '../' . htmlspecialchars($product['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name'] ?? ''); ?>"
                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                        <?php else: ?>
                            <div class="bg-light d-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px; border-radius: 5px;">
                                <i class="fas fa-image text-muted"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($product['name'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($product['category_name'] ?? ''); ?></td>
                    <td><?php echo formatRupiah($product['price'] ?? 0); ?></td>
                    <td>
                        <span class="badge bg-<?php echo ($product['stock'] ?? 0) < 10 ? 'danger' : 'success'; ?>">
                            <?php echo ($product['stock'] ?? 0); ?> units
                        </span>
                    </td>
                    <td><?php echo $product['created_at'] ? date('M d, Y', strtotime($product['created_at'])) : ''; ?></td>
                    <td>
                        <div class="btn-group">
                            <a href="edit_product.php?id=<?php echo $product['id']; ?>" 
                               class="btn btn-sm btn-primary" 
                               data-bs-toggle="tooltip" 
                               title="Edit Product">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="products.php?delete=<?php echo $product['id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this product?')"
                               data-bs-toggle="tooltip" 
                               title="Delete Product">
                                <i class="fas fa-trash"></i>
                            </a>
                            <button type="button" 
                                    class="btn btn-sm btn-info"
                                    onclick="viewProduct(<?php echo $product['id']; ?>)"
                                    data-bs-toggle="tooltip" 
                                    title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if($total_pages > 1): ?>
    <nav aria-label="Page navigation" class="mt-4">
        <ul class="pagination justify-content-center">
            <?php for($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
            </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<!-- View Product Modal -->
<div class="modal fade" id="viewProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Product Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="productDetails">
                Loading...
            </div>
        </div>
    </div>
</div>

<script>
function viewProduct(productId) {
    const modal = new bootstrap.Modal(document.getElementById('viewProductModal'));
    document.getElementById('productDetails').innerHTML = 'Loading...';
    
    fetch(`view_product.php?id=${productId}`)
        .then(response => response.text())
        .then(html => {
            document.getElementById('productDetails').innerHTML = html;
            
            // Reinitialize tooltips in modal
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        })
        .catch(error => {
            document.getElementById('productDetails').innerHTML = 
                '<div class="alert alert-danger">Error loading product details</div>';
        });
    
    modal.show();
}

// Enable tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});
</script>

<?php include 'includes/admin_footer.php'; ?>