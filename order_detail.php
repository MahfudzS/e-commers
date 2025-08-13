<?php
session_start();
require_once 'config/database.php';
require_once 'includes/helper.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$order_id = (int)$_GET['id'];

// Get order details with payment information
$stmt = $pdo->prepare("
    SELECT o.*, 
           u.username, u.email, u.full_name,
           pm.name as payment_method_name, pm.type as payment_method_type,
           pd.virtual_account, pd.expired_at, pd.payment_status as payment_detail_status
    FROM orders o
    JOIN users u ON o.user_id = u.id
    LEFT JOIN payment_methods pm ON o.payment_method_id = pm.id
    LEFT JOIN payment_details pd ON o.id = pd.order_id
    WHERE o.id = ? AND o.user_id = ?
");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: orders.php");
    exit;
}

// Get order items
$stmt = $pdo->prepare("
    SELECT oi.*, p.name as product_name, p.image
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Order Details</h2>
        </div>
        <a href="orders.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Orders
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Order Status -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title">Order #<?php echo str_pad($order['id'], 8, '0', STR_PAD_LEFT); ?></h5>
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
                    </div>
                    <p class="text-muted mb-0">
                        Order Date: <?php echo date('F d, Y H:i:s', strtotime($order['created_at'])); ?>
                    </p>
                </div>
            </div>

            <!-- Order Items -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-4">Order Items</h5>
                    <?php foreach ($items as $item): ?>
                    <div class="d-flex align-items-center mb-3">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                             alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                             class="me-3" style="width: 64px; height: 64px; object-fit: cover;">
                        <div class="flex-grow-1">
                            <h6 class="mb-0"><?php echo htmlspecialchars($item['product_name']); ?></h6>
                            <small class="text-muted">
                                <?php echo formatRupiah($item['price']); ?> x <?php echo $item['quantity']; ?>
                            </small>
                        </div>
                        <div class="text-end">
                            <strong><?php echo formatRupiah($item['price'] * $item['quantity']); ?></strong>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="text-end">
                        <h5>Total: <?php echo formatRupiah($order['total_amount']); ?></h5>
                    </div>
                </div>
            </div>

            <!-- Shipping Information -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-4">Shipping Information</h5>
                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Payment Information -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-4">Payment Information</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td>Method:</td>
                            <td><?php echo htmlspecialchars($order['payment_method_name']); ?></td>
                        </tr>
                        <tr>
                            <td>Status:</td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo match($order['payment_status']) {
                                        'paid' => 'success',
                                        'pending' => 'warning',
                                        'expired' => 'danger',
                                        'failed' => 'danger',
                                        default => 'secondary'
                                    };
                                ?>">
                                    <?php echo ucfirst($order['payment_status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php if ($order['payment_method_type'] != 'cod' && $order['virtual_account']): ?>
                        <tr>
                            <td>Virtual Account:</td>
                            <td>
                                <?php echo htmlspecialchars($order['virtual_account']); ?>
                                <button class="btn btn-sm btn-outline-primary ms-2" 
                                        onclick="copyToClipboard('<?php echo $order['virtual_account']; ?>')">
                                    Copy
                                </button>
                            </td>
                        </tr>
                        <?php if ($order['payment_status'] == 'pending'): ?>
                        <tr>
                            <td>Expires:</td>
                            <td><?php echo date('Y-m-d H:i:s', strtotime($order['expired_at'])); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php endif; ?>
                    </table>
                </div>
            </div>

            <!-- Order Timeline -->
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4">Order Timeline</h5>
                    <div class="timeline">
                        <?php
                        $timeline = [
                            'pending' => [
                                'icon' => 'clock',
                                'text' => 'Order Placed',
                                'date' => $order['created_at']
                            ],
                            'processing' => [
                                'icon' => 'cog',
                                'text' => 'Processing',
                                'date' => $order['status'] == 'processing' ? $order['updated_at'] : null
                            ],
                            'shipped' => [
                                'icon' => 'truck',
                                'text' => 'Shipped',
                                'date' => $order['status'] == 'shipped' ? $order['updated_at'] : null
                            ],
                            'delivered' => [
                                'icon' => 'check-circle',
                                'text' => 'Delivered',
                                'date' => $order['status'] == 'delivered' ? $order['updated_at'] : null
                            ]
                        ];
                        
                        $current_status = $order['status'];
                        $passed = true;
                        
                        foreach ($timeline as $status => $info):
                            if ($order['status'] != 'cancelled'):
                        ?>
                        <div class="timeline-item <?php echo $passed ? 'completed' : ''; ?>">
                            <i class="fas fa-<?php echo $info['icon']; ?>"></i>
                            <div>
                                <strong><?php echo $info['text']; ?></strong>
                                <?php if ($info['date']): ?>
                                <div class="text-muted small">
                                    <?php echo date('Y-m-d H:i:s', strtotime($info['date'])); ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php
                            endif;
                            if ($status == $current_status) $passed = false;
                        endforeach;
                        
                        if ($order['status'] == 'cancelled'):
                        ?>
                        <div class="timeline-item cancelled">
                            <i class="fas fa-times-circle"></i>
                            <div>
                                <strong>Order Cancelled</strong>
                                <div class="text-muted small">
                                    <?php echo date('Y-m-d H:i:s', strtotime($order['updated_at'])); ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding: 0;
}

.timeline-item {
    display: flex;
    align-items: flex-start;
    position: relative;
    padding-left: 30px;
    padding-bottom: 20px;
    border-left: 2px solid #e9ecef;
}

.timeline-item.completed {
    border-left-color: #28a745;
}

.timeline-item.cancelled {
    border-left-color: #dc3545;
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

.timeline-item.cancelled i {
    color: #dc3545;
}

.timeline-item:last-child {
    border-left: none;
    padding-bottom: 0;
}
</style>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Virtual Account number copied to clipboard!');
    }, function(err) {
        console.error('Could not copy text: ', err);
    });
}
</script>

<?php include 'includes/footer.php'; ?>