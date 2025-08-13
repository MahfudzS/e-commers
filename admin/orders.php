<?php
include 'includes/admin_header.php';

// Handle status updates
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $order_id]);
    
    header("Location: orders.php?status=" . urlencode($_GET['status'] ?? ''));
    exit;
}

// Get filter status
$status_filter = $_GET['status'] ?? '';

// Base query
$base_query = "
    SELECT o.*, 
           u.username, 
           u.email,
           COUNT(oi.id) as total_items
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    LEFT JOIN order_items oi ON o.id = oi.order_id
";

$params = [];

// Add status filter if selected
if (!empty($status_filter)) {
    $base_query .= " WHERE o.status = ?";
    $params[] = $status_filter;
}

// Add group by
$base_query .= " GROUP BY o.id";

// Add ordering
$base_query .= " ORDER BY o.created_at DESC";

// Prepare and execute query
$stmt = $pdo->prepare($base_query);
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Get counts for each status
$status_counts = [];
$status_query = "
    SELECT status, COUNT(*) as count 
    FROM orders 
    GROUP BY status
";
$stmt = $pdo->query($status_query);
while ($row = $stmt->fetch()) {
    $status_counts[$row['status']] = $row['count'];
}

// Get total orders
$total_orders = array_sum($status_counts);
?>

<div class="admin-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Orders Management</h3>
    </div>

    <!-- Status Filter -->
    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link <?php echo empty($status_filter) ? 'active' : ''; ?>" href="orders.php">
                All (<?php echo $total_orders; ?>)
            </a>
        </li>
        <?php
        $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        foreach ($statuses as $status):
        ?>
        <li class="nav-item">
            <a class="nav-link <?php echo $status_filter === $status ? 'active' : ''; ?>" 
               href="?status=<?php echo $status; ?>">
                <?php echo ucfirst($status); ?> 
                (<?php echo $status_counts[$status] ?? 0; ?>)
            </a>
        </li>
        <?php endforeach; ?>
    </ul>

    <!-- Orders Table -->
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Payment Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="8" class="text-center py-4">
                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                        <p class="text-muted mb-0">No orders found</p>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#<?php echo str_pad($order['id'], 8, '0', STR_PAD_LEFT); ?></td>
                    <td>
                        <div><?php echo htmlspecialchars($order['username']); ?></div>
                        <small class="text-muted"><?php echo htmlspecialchars($order['email']); ?></small>
                    </td>
                    <td><?php echo $order['total_items']; ?> items</td>
                    <td><?php echo formatRupiah($order['total_amount']); ?></td>
                    <td>
                        <form method="POST" class="status-form">
                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                            <select class="form-select form-select-sm status-select" 
                                    name="status" 
                                    onchange="this.form.submit()"
                                    style="width: 130px;">
                                <?php foreach ($statuses as $status): ?>
                                <option value="<?php echo $status; ?>" 
                                        <?php echo $order['status'] === $status ? 'selected' : ''; ?>>
                                    <?php echo ucfirst($status); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="hidden" name="update_status" value="1">
                        </form>
                    </td>
                    <td>
                        <select class="form-select form-select-sm payment-status-select" 
                                data-order-id="<?php echo $order['id']; ?>"
                                style="width: 130px;">
                            <option value="pending" <?php echo $order['payment_status'] === 'pending' ? 'selected' : ''; ?>>
                                Pending
                            </option>
                            <option value="paid" <?php echo $order['payment_status'] === 'paid' ? 'selected' : ''; ?>>
                                Paid
                            </option>
                            <option value="expired" <?php echo $order['payment_status'] === 'expired' ? 'selected' : ''; ?>>
                                Expired
                            </option>
                            <option value="failed" <?php echo $order['payment_status'] === 'failed' ? 'selected' : ''; ?>>
                                Failed
                            </option>
                        </select>
                    </td>
                    <td><?php echo date('Y-m-d H:i:s', strtotime($order['created_at'])); ?></td>
                    <td>
                        <button type="button" class="btn btn-sm btn-info" 
                                onclick="viewOrder(<?php echo $order['id']; ?>)"
                                data-bs-toggle="modal" 
                                data-bs-target="#orderModal">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Order Details Modal -->
<div class="modal fade" id="orderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Order Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="orderDetails">
                Loading...
            </div>
        </div>
    </div>
</div>

<script>
// Tambahkan di bagian <script>
document.querySelectorAll('.payment-status-select').forEach(select => {
    select.addEventListener('change', function() {
        const orderId = this.getAttribute('data-order-id');
        const newStatus = this.value;
        
        if (!confirm('Are you sure you want to update this payment status?')) {
            this.value = this.getAttribute('data-original');
            return false;
        }

        fetch('update_payment_status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `order_id=${orderId}&payment_status=${newStatus}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update badge color
                const badge = this.parentElement.querySelector('.badge');
                if (badge) {
                    badge.className = `badge bg-${
                        newStatus === 'paid' ? 'success' :
                        newStatus === 'pending' ? 'warning' :
                        'danger'
                    }`;
                    badge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
                }
                
                // Store new value as original
                this.setAttribute('data-original', newStatus);
            } else {
                alert('Failed to update payment status');
                this.value = this.getAttribute('data-original');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating payment status');
            this.value = this.getAttribute('data-original');
        });
    });
    
    // Store original value
    select.setAttribute('data-original', select.value);
});

function viewOrder(orderId) {
    const orderDetails = document.getElementById('orderDetails');
    orderDetails.innerHTML = 'Loading...';
    
    fetch('get_order_details.php?id=' + orderId)
        .then(response => response.text())
        .then(html => {
            orderDetails.innerHTML = html;
        })
        .catch(error => {
            orderDetails.innerHTML = 'Error loading order details: ' + error;
        });
}

// Add confirmation for status changes
document.querySelectorAll('.status-select').forEach(select => {
    select.addEventListener('change', function() {
        if (!confirm('Are you sure you want to update this order\'s status?')) {
            this.value = this.getAttribute('data-original');
            return false;
        }
    });
    
    // Store original value
    select.setAttribute('data-original', select.value);
});
</script>

<style>
.nav-tabs .nav-link {
    color: #495057;
    border: none;
    padding: 0.5rem 1rem;
    margin-right: 1rem;
}

.nav-tabs .nav-link:hover {
    border: none;
    color: #0d6efd;
}

.nav-tabs .nav-link.active {
    color: #0d6efd;
    font-weight: 600;
    border: none;
    border-bottom: 2px solid #0d6efd;
}

.status-form {
    margin: 0;
    padding: 0;
}

.status-select {
    background-color: transparent;
    border: 1px solid #dee2e6;
}

.status-select:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.payment-status-select {
    background-color: transparent;
    border: 1px solid #dee2e6;
    font-size: 0.875rem;
}

.payment-status-select:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}
</style>

<?php include 'includes/admin_footer.php'; ?>