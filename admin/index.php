<?php include 'includes/admin_header.php'; ?>

<div class="row g-4">
    <!-- Statistics Cards -->
    <div class="col-md-3">
        <div class="admin-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <?php
                    $stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'");
                    $pending_orders = $stmt->fetchColumn();
                    ?>
                    <h6 class="text-muted mb-2">Pending Orders</h6>
                    <h3 class="mb-0"><?php echo $pending_orders; ?></h3>
                </div>
                <div class="bg-primary bg-opacity-10 p-3 rounded">
                    <i class="fas fa-shopping-cart text-primary fa-2x"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="admin-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <?php
                    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
                    $total_users = $stmt->fetchColumn();
                    ?>
                    <h6 class="text-muted mb-2">Total Users</h6>
                    <h3 class="mb-0"><?php echo $total_users; ?></h3>
                </div>
                <div class="bg-success bg-opacity-10 p-3 rounded">
                    <i class="fas fa-users text-success fa-2x"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="admin-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <?php
                    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
                    $total_products = $stmt->fetchColumn();
                    ?>
                    <h6 class="text-muted mb-2">Total Products</h6>
                    <h3 class="mb-0"><?php echo $total_products; ?></h3>
                </div>
                <div class="bg-info bg-opacity-10 p-3 rounded">
                    <i class="fas fa-box text-info fa-2x"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="admin-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <?php
                    $stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status = 'delivered'");
                    $total_revenue = $stmt->fetchColumn();
                    ?>
                    <h6 class="text-muted mb-2">Total Revenue</h6>
                    <h3 class="mb-0"><?php echo formatRupiah($total_revenue); ?></h3>
                </div>
                <div class="bg-warning bg-opacity-10 p-3 rounded">
                    <i class="fas fa-dollar-sign text-warning fa-2x"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="col-md-8">
        <div class="admin-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">Recent Orders</h5>
                <a href="orders.php" class="btn btn-primary btn-sm">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("
                            SELECT o.*, u.username 
                            FROM orders o 
                            JOIN users u ON o.user_id = u.id 
                            ORDER BY o.created_at DESC 
                            LIMIT 5
                        ");
                        while($order = $stmt->fetch()):
                        ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['username']); ?></td>
                            <td><?php echo formatRupiah($order['total_amount']); ?></td>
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
                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Low Stock Products -->
    <div class="col-md-4">
        <div class="admin-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">Low Stock Products</h5>
                <a href="products.php" class="btn btn-primary btn-sm">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("
                            SELECT * FROM products 
                            WHERE stock < 10 
                            ORDER BY stock ASC 
                            LIMIT 5
                        ");
                        while($product = $stmt->fetch()):
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td>
                                <span class="badge bg-danger"><?php echo $product['stock']; ?> left</span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>