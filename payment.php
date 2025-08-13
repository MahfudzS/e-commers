<?php
session_start();
require_once 'config/database.php';
require_once 'includes/helper.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['order_id'])) {
    header("Location: index.php");
    exit;
}

$order_id = $_GET['order_id'];

// Get order and payment details
$stmt = $pdo->prepare("
    SELECT o.*, pm.name as payment_method_name, pm.type as payment_method_type,
           pd.virtual_account, pd.expired_at
    FROM orders o
    JOIN payment_methods pm ON o.payment_method_id = pm.id
    LEFT JOIN payment_details pd ON o.id = pd.order_id
    WHERE o.id = ? AND o.user_id = ?
");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: index.php");
    exit;
}

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="fas fa-credit-card text-primary fa-3x"></i>
                    </div>
                    <h2 class="card-title mb-4">Payment Information</h2>

                    <div class="alert alert-info">
                        Please complete your payment before:
                        <strong><?php echo date('Y-m-d H:i:s', strtotime($order['expired_at'])); ?></strong>
                    </div>

                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Payment Details</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td>Order ID</td>
                                    <td>: #<?php echo str_pad($order['id'], 8, '0', STR_PAD_LEFT); ?></td>
                                </tr>
                                <tr>
                                    <td>Amount</td>
                                    <td>: <?php echo formatRupiah($order['total_amount']); ?></td>
                                </tr>
                                <tr>
                                    <td>Payment Method</td>
                                    <td>: <?php echo htmlspecialchars($order['payment_method_name']); ?></td>
                                </tr>
                                <tr>
                                    <td>Virtual Account</td>
                                    <td>
                                        : <strong><?php echo htmlspecialchars($order['virtual_account']); ?></strong>
                                        <button class="btn btn-sm btn-outline-primary ms-2" 
                                                onclick="copyToClipboard('<?php echo $order['virtual_account']; ?>')">
                                            Copy
                                        </button>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="text-start mb-4">
                        <h5>Payment Instructions</h5>
                        <ol class="list-group list-group-numbered">
                            <li class="list-group-item">Open your mobile banking or e-wallet application</li>
                            <li class="list-group-item">Select Virtual Account / Transfer payment</li>
                            <li class="list-group-item">Enter the Virtual Account number above</li>
                            <li class="list-group-item">Verify the payment amount and complete the payment</li>
                            <li class="list-group-item">Keep your payment receipt</li>
                        </ol>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="order_confirmation.php?id=<?php echo $order['id']; ?>" class="btn btn-primary">
                            Check Order Status
                        </a>
                        <a href="index.php" class="btn btn-outline-secondary">
                            Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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