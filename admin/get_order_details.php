<?php
session_start();
require_once '../config/database.php';
require_once '../includes/helper.php'; // Tambahkan ini untuk menggunakan formatRupiah()

if(!isset($_SESSION['admin_id'])) {
    die('Unauthorized');
}

if(!isset($_GET['id'])) {
    die('Invalid request');
}

$order_id = (int)$_GET['id'];

// Get order details
$stmt = $pdo->prepare("
    SELECT o.*, u.username, u.email, u.full_name, u.phone
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.id = ?
");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if(!$order) {
    die('Order not found');
}

// Get order items
$stmt = $pdo->prepare("
    SELECT oi.*, p.name as product_name
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();
?>

<div class="container-fluid p-0">
    <div class="row">
        <div class="col-md-6">
            <h6>Customer Information</h6>
            <p>
                <strong>Name:</strong> <?php echo htmlspecialchars($order['full_name']); ?><br>
                <strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?><br>
                <strong>Phone:</strong> <?php echo htmlspecialchars($order['phone'] ?? 'N/A'); ?><br>
            </p>
        </div>
        <div class="col-md-6">
            <h6>Order Information</h6>
            <p>
                <strong>Order ID:</strong> #<?php echo str_pad($order['id'], 8, '0', STR_PAD_LEFT); ?><br>
                <strong>Date:</strong> <?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?><br>
                <strong>Status:</strong> 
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
            </p>
        </div>
    </div>

    <h6 class="mt-4">Order Items</h6>
    <div class="table-responsive">
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($items as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                    <td><?php echo formatRupiah($item['price']); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td><?php echo formatRupiah($item['price'] * $item['quantity']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end"><strong>Total Amount:</strong></td>
                    <td><strong><?php echo formatRupiah($order['total_amount']); ?></strong></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="mt-4">
        <h6>Shipping Address</h6>
        <p><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
    </div>

    <!-- Add Order Timeline -->
    <div class="mt-4">
        <h6>Order Timeline</h6>
        <div class="timeline">
            <?php
            $timeline = [
                'pending' => ['icon' => 'clock', 'text' => 'Order Placed'],
                'processing' => ['icon' => 'cog', 'text' => 'Processing'],
                'shipped' => ['icon' => 'truck', 'text' => 'Shipped'],
                'delivered' => ['icon' => 'check-circle', 'text' => 'Delivered']
            ];
            
            $current_status = $order['status'];
            $passed = true;
            ?>
            
            <?php foreach($timeline as $status => $info): ?>
                <div class="timeline-item <?php echo $passed ? 'completed' : ''; ?>">
                    <i class="fas fa-<?php echo $info['icon']; ?>"></i>
                    <span><?php echo $info['text']; ?></span>
                    <small class="text-muted">
                        <?php 
                        if($status == $current_status) {
                            echo date('M d, Y H:i', strtotime($order['updated_at']));
                        }
                        ?>
                    </small>
                </div>
                <?php
                if($status == $current_status) {
                    $passed = false;
                }
                ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding: 20px 0;
}

.timeline-item {
    padding: 10px 0;
    position: relative;
    padding-left: 30px;
    border-left: 2px solid #e9ecef;
}

.timeline-item.completed {
    border-left-color: #28a745;
}

.timeline-item i {
    position: absolute;
    left: -11px;
    background: white;
    padding: 2px;
    color: #6c757d;
}

.timeline-item.completed i {
    color: #28a745;
}

.timeline-item:last-child {
    border-left: none;
}
</style>