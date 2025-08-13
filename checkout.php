<?php
session_start();
require_once 'config/database.php';
require_once 'includes/helper.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get user's default address
$stmt = $pdo->prepare("SELECT address, phone FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Get payment methods
$stmt = $pdo->query("SELECT * FROM payment_methods WHERE status = 1 ORDER BY type, name");
$payment_methods = $stmt->fetchAll();

// Group payment methods by type
$grouped_methods = [];
foreach ($payment_methods as $method) {
    $grouped_methods[$method['type']][] = $method;
}

// Get cart items
$stmt = $pdo->prepare("
    SELECT c.*, p.name, p.price, p.stock 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$cart_items = $stmt->fetchAll();

if (empty($cart_items)) {
    header("Location: cart.php");
    exit;
}

// Calculate total
$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Get current date and user info
date_default_timezone_set('UTC');
$current_date = date('Y-m-d H:i:s');
$current_user = $_SESSION['username'];

// Process checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    try {
        $pdo->beginTransaction();

        // Validate payment method
        $payment_method_id = $_POST['payment_method'];
        $stmt = $pdo->prepare("SELECT * FROM payment_methods WHERE id = ? AND status = 1");
        $stmt->execute([$payment_method_id]);
        $payment_method = $stmt->fetch();

        if (!$payment_method) {
            throw new Exception("Invalid payment method");
        }

        // Create order
        $stmt = $pdo->prepare("
            INSERT INTO orders (user_id, total_amount, shipping_address, phone, payment_method_id, status, payment_status) 
            VALUES (?, ?, ?, ?, ?, 'pending', 'pending')
        ");
        $stmt->execute([
            $_SESSION['user_id'],
            $total,
            $_POST['shipping_address'],
            $_POST['phone'],
            $payment_method_id
        ]);
        
        $order_id = $pdo->lastInsertId();

        // Create payment details for non-COD payments
        if ($payment_method['type'] != 'cod') {
            $virtual_account = strtoupper($payment_method['code']) . rand(100000000000, 999999999999);
            $expired_at = date('Y-m-d H:i:s', strtotime('+24 hours'));

            $stmt = $pdo->prepare("
                INSERT INTO payment_details (order_id, payment_method_id, virtual_account, amount, expired_at)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $order_id,
                $payment_method_id,
                $virtual_account,
                $total,
                $expired_at
            ]);
        }

        // Create order items and update stock
        foreach ($cart_items as $item) {
            $stmt = $pdo->prepare("
                INSERT INTO order_items (order_id, product_id, quantity, price) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([
                $order_id,
                $item['product_id'],
                $item['quantity'],
                $item['price']
            ]);

            // Update product stock
            $stmt = $pdo->prepare("
                UPDATE products 
                SET stock = stock - ? 
                WHERE id = ? AND stock >= ?
            ");
            $stmt->execute([
                $item['quantity'],
                $item['product_id'],
                $item['quantity']
            ]);
        }

        // Clear cart
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);

        $pdo->commit();
        
        // Redirect based on payment method
        if ($payment_method['type'] == 'cod') {
            header("Location: order_confirmation.php?id=" . $order_id);
        } else {
            header("Location: payment.php?order_id=" . $order_id);
        }
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Error processing your order: " . $e->getMessage();
    }
}

include 'includes/header.php';
?>

<div class="container my-5">
    <!-- Current Date and User Info -->
    <div class="mb-4">
        <h4>Checkout</h4>
        <small class="text-muted">
            Current Date and Time (UTC - YYYY-MM-DD HH:MM:SS formatted): <?php echo $current_date; ?><br>
            Current User's Login: <?php echo htmlspecialchars($current_user); ?>
        </small>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Shipping Information -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Shipping Information</h5>
                    
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" id="checkoutForm">
                        <div class="mb-3">
                            <label for="shipping_address" class="form-label">Shipping Address</label>
                            <textarea class="form-control" id="shipping_address" name="shipping_address" 
                                    rows="3" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                            <?php if (!empty($user['address'])): ?>
                            <div class="form-text">Using your default address from profile</div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                            <?php if (!empty($user['phone'])): ?>
                            <div class="form-text">Using your phone number from profile</div>
                            <?php endif; ?>
                        </div>

                        <!-- Payment Methods -->
                        <div class="mb-3">
                            <h6>Payment Method</h6>
                            
                            <?php if (isset($grouped_methods['cod'])): ?>
                            <div class="mb-3">
                                <h6 class="text-muted small">Cash on Delivery</h6>
                                <?php foreach ($grouped_methods['cod'] as $method): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" 
                                           id="payment_<?php echo $method['id']; ?>" 
                                           value="<?php echo $method['id']; ?>" required>
                                    <label class="form-check-label" for="payment_<?php echo $method['id']; ?>">
                                        <?php echo htmlspecialchars($method['name']); ?>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>

                            <?php if (isset($grouped_methods['ewallet'])): ?>
                            <div class="mb-3">
                                <h6 class="text-muted small">E-Wallet</h6>
                                <?php foreach ($grouped_methods['ewallet'] as $method): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" 
                                           id="payment_<?php echo $method['id']; ?>" 
                                           value="<?php echo $method['id']; ?>" required>
                                    <label class="form-check-label" for="payment_<?php echo $method['id']; ?>">
                                        <?php echo htmlspecialchars($method['name']); ?>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>

                            <?php if (isset($grouped_methods['bank'])): ?>
                            <div class="mb-3">
                                <h6 class="text-muted small">Virtual Account</h6>
                                <?php foreach ($grouped_methods['bank'] as $method): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" 
                                           id="payment_<?php echo $method['id']; ?>" 
                                           value="<?php echo $method['id']; ?>" required>
                                    <label class="form-check-label" for="payment_<?php echo $method['id']; ?>">
                                        <?php echo htmlspecialchars($method['name']); ?>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" name="place_order" class="btn btn-primary">
                            Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Order Summary -->
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Order Summary</h5>
                    <?php foreach ($cart_items as $item): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span><?php echo htmlspecialchars($item['name']); ?> x <?php echo $item['quantity']; ?></span>
                        <span><?php echo formatRupiah($item['price'] * $item['quantity']); ?></span>
                    </div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total</span>
                        <strong><?php echo formatRupiah($total); ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>