<?php
session_start();
require_once 'config/database.php';
require_once 'includes/helper.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get user's orders with details
$stmt = $pdo->prepare("
    SELECT 
        o.id as order_id,
        o.order_number,
        o.total_amount,
        o.status,
        o.created_at,
        o.payment_status,
        oi.product_id,
        oi.quantity,
        oi.price as item_price,
        p.name as product_name,
        p.image as product_image,
        COALESCE(r.id, 0) as review_id
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN products p ON oi.product_id = p.id
    LEFT JOIN reviews r ON p.id = r.product_id AND r.user_id = o.user_id
    WHERE o.user_id = ?
    ORDER BY o.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_GROUP);
?>

<?php include 'includes/header.php'; ?>

<div class="container my-5">

    <h2 class="mb-4">My Orders</h2>

    <?php if (empty($orders)): ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
            <p class="text-muted">You haven't placed any orders yet.</p>
            <a href="products.php" class="btn btn-primary">Start Shopping</a>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order_id => $order_items): ?>
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <strong>Order #<?php echo htmlspecialchars($order_items[0]['order_number'] ?? ''); ?></strong>
                        </div>
                        <div class="col-md-4 text-md-center">
                            <span class="text-muted">
                                <?php echo date('M d, Y H:i', strtotime($order_items[0]['created_at'])); ?>
                            </span>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <span class="badge bg-<?php 
                                echo $order_items[0]['status'] === 'delivered' ? 'success' : 
                                    ($order_items[0]['status'] === 'processing' ? 'warning' : 
                                    ($order_items[0]['status'] === 'cancelled' ? 'danger' : 'info')); 
                            ?>">
                                <?php echo ucfirst($order_items[0]['status']); ?>
                            </span>
                            <span class="badge bg-<?php 
                                echo $order_items[0]['payment_status'] === 'paid' ? 'success' : 
                                    ($order_items[0]['payment_status'] === 'pending' ? 'warning' : 'danger'); 
                            ?>">
                                <?php echo ucfirst($order_items[0]['payment_status']); ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <?php foreach ($order_items as $item): ?>
                        <div class="row align-items-center mb-3">
                            <div class="col-md-2">
                                <?php if ($item['product_image']): ?>
                                    <img src="<?php echo htmlspecialchars($item['product_image']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                         class="img-thumbnail" style="width: 80px;">
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4">
                                <h6 class="mb-1"><?php echo htmlspecialchars($item['product_name']); ?></h6>
                                <small class="text-muted">
                                    Quantity: <?php echo $item['quantity']; ?> x 
                                    <?php echo formatRupiah($item['item_price']); ?>
                                </small>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <strong><?php echo formatRupiah($item['item_price'] * $item['quantity']); ?></strong>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <?php if ($item['status'] === 'delivered'): ?>
                                    <?php if ($item['review_id']): ?>
                                        <a href="review.php?product_id=<?php echo $item['product_id']; ?>" 
                                           class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-edit"></i> Edit Review
                                        </a>
                                    <?php else: ?>
                                        <a href="review.php?product_id=<?php echo $item['product_id']; ?>" 
                                           class="btn btn-primary btn-sm">
                                            <i class="fas fa-star"></i> Write Review
                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="card-footer bg-light">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <small class="text-muted">
                                Order Total: <strong><?php echo formatRupiah($order_items[0]['total_amount']); ?></strong>
                            </small>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <?php if ($order_items[0]['status'] === 'processing'): ?>
                                <button type="button" 
                                        class="btn btn-sm btn-outline-secondary"
                                        onclick="trackOrder('<?php echo $order_items[0]['order_number']; ?>')">
                                    Track Order
                                </button>
                            <?php endif; ?>
                            <a href="order_detail.php?id=<?php echo $order_id; ?>" 
                               class="btn btn-sm btn-outline-primary">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Track Order Modal -->
<div class="modal fade" id="trackOrderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Track Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="trackingDetails">
                <div class="d-flex justify-content-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function trackOrder(orderNumber) {
    const modal = new bootstrap.Modal(document.getElementById('trackOrderModal'));
    modal.show();
    
    // Simulate tracking data loading
    setTimeout(() => {
        document.getElementById('trackingDetails').innerHTML = `
            <div class="timeline">
                <div class="timeline-item">
                    <i class="fas fa-circle text-success"></i>
                    <div class="timeline-content">
                        <h6 class="mb-1">Order Confirmed</h6>
                        <small class="text-muted">Your order has been confirmed</small>
                    </div>
                </div>
                <div class="timeline-item">
                    <i class="fas fa-circle text-primary"></i>
                    <div class="timeline-content">
                        <h6 class="mb-1">Processing</h6>
                        <small class="text-muted">Your order is being processed</small>
                    </div>
                </div>
                <!-- Add more tracking steps as needed -->
            </div>
        `;
    }, 1000);
}
</script>

<style>
.timeline {
    position: relative;
    padding: 20px 0;
}

.timeline-item {
    position: relative;
    padding-left: 30px;
    margin-bottom: 20px;
}

.timeline-item:before {
    content: '';
    position: absolute;
    left: 4px;
    top: 20px;
    bottom: -20px;
    width: 2px;
    background: #e9ecef;
}

.timeline-item:last-child:before {
    display: none;
}

.timeline-item i {
    position: absolute;
    left: 0;
    top: 4px;
    font-size: 10px;
}

.timeline-content {
    padding-left: 10px;
}
</style>

<?php include 'includes/footer.php'; ?>