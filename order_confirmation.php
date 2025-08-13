<?php
session_start();
require_once 'config/database.php';
require_once 'includes/helper.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

// Get order details
$stmt = $pdo->prepare("
    SELECT o.*, u.username, u.email 
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.id = ? AND o.user_id = ?
");
$stmt->execute([$_GET['id'], $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: index.php");
    exit;
}

// Get order items
$stmt = $pdo->prepare("
    SELECT oi.*, p.name, p.image
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$stmt->execute([$order['id']]);
$items = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="card border-success">
        <div class="card-body text-center p-5">
            <div class="mb-4">
                <i class="fas fa-check-circle text-success fa-4x"></i>
            </div>
            <h2 class="card-title mb-3">Thank You for Your Order!</h2>
            <p class="card-text mb-4">
                Your order has been placed successfully.<br>
                Order ID: #<?php echo str_pad($order['id'], 8, '0', STR_PAD_LEFT); ?>
            </p>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-4">Order Details</h5>
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <tr>
                                <td style="width: 200px;"><strong>Order Date:</strong></td>
                                <td><?php echo date('F d, Y H:i:s', strtotime($order['created_at'])); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Order Status:</strong></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo match($order['status']) {
                                            'pending' => 'warning',
                                            'processing' => 'info',
                                            'shipped' => 'primary',
                                            'delivered' => 'success',
                                            'cancelled' => 'danger',
                                            default => 'secondary'
                                        };
                                    ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Shipping Address:</strong></td>
                                <td><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4">Order Items</h5>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                                                 alt="<?php echo htmlspecialchars($item['name']); ?>"
                                                 style="width: 50px; height: 50px; object-fit: cover;"
                                                 class="me-3">
                                            <div>
                                                <?php echo htmlspecialchars($item['name']); ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo formatRupiah($item['price']); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td class="text-end"><?php echo formatRupiah($item['price'] * $item['quantity']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td class="text-end"><strong><?php echo formatRupiah($order['total_amount']); ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4">What's Next?</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-envelope text-primary me-2"></i>
                            We'll send you an order confirmation email with your order details.
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-box text-primary me-2"></i>
                            Your order will be processed and prepared for shipping.
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-truck text-primary me-2"></i>
                            Once shipped, we'll send you tracking information.
                        </li>
                    </ul>
                    <div class="d-grid gap-2 mt-4">
                        <a href="index.php" class="btn btn-primary">
                            <i class="fas fa-home me-2"></i>Return to Home
                        </a>
                        <a href="orders.php" class="btn btn-outline-primary">
                            <i class="fas fa-list me-2"></i>View All Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>