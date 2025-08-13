<?php
session_start();
require_once 'config/database.php';
require_once 'includes/helper.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Check if product ID is provided
if (!isset($_GET['product_id'])) {
    header("Location: orders.php");
    exit;
}

$product_id = (int)$_GET['product_id'];
$user_id = $_SESSION['user_id'];

// Check if user has purchased this product
$stmt = $pdo->prepare("
    SELECT DISTINCT o.id, o.created_at
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    WHERE o.user_id = ? 
    AND oi.product_id = ?
    AND o.status = 'delivered'
    ORDER BY o.created_at DESC
    LIMIT 1
");
$stmt->execute([$user_id, $product_id]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: orders.php");
    exit;
}

// Get product details
$stmt = $pdo->prepare("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.id = ?
");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

// Check if user has already reviewed this product
$stmt = $pdo->prepare("
    SELECT * FROM reviews 
    WHERE user_id = ? AND product_id = ?
");
$stmt->execute([$user_id, $product_id]);
$existing_review = $stmt->fetch();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $rating = (int)$_POST['rating'];
        $comment = trim($_POST['comment']);

        // Validate input
        if ($rating < 1 || $rating > 5) {
            throw new Exception("Please select a rating between 1 and 5 stars");
        }

        if (empty($comment)) {
            throw new Exception("Please provide a review comment");
        }

        if ($existing_review) {
            // Update existing review
            $stmt = $pdo->prepare("
                UPDATE reviews 
                SET rating = ?,
                    comment = ?,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
            $stmt->execute([$rating, $comment, $existing_review['id']]);
            $success = "Your review has been updated successfully!";
        } else {
            // Insert new review
            $stmt = $pdo->prepare("
                INSERT INTO reviews (product_id, user_id, rating, comment)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$product_id, $user_id, $rating, $comment]);
            $success = "Thank you for your review!";
        }

        // Refresh existing review data
        $stmt = $pdo->prepare("
            SELECT * FROM reviews 
            WHERE user_id = ? AND product_id = ?
        ");
        $stmt->execute([$user_id, $product_id]);
        $existing_review = $stmt->fetch();

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Write a Review</h5>
                </div>
                <div class="card-body">
                    <?php if (isset($success)): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?php echo $success; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <div class="mb-4">
                        <div class="d-flex align-items-center">
                            <?php if ($product['image']): ?>
                                <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                                     class="img-thumbnail me-3" style="width: 100px;">
                            <?php endif; ?>
                            <div>
                                <h5 class="mb-1"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <p class="text-muted mb-0">
                                    Category: <?php echo htmlspecialchars($product['category_name']); ?>
                                </p>
                                <small class="text-muted">
                                    Purchased on: <?php echo date('M d, Y', strtotime($order['created_at'])); ?>
                                </small>
                            </div>
                        </div>
                    </div>

                    <form method="POST" id="reviewForm">
                        <div class="mb-3">
                            <label class="form-label">Your Rating</label>
                            <div class="rating">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input type="radio" 
                                       name="rating" 
                                       value="<?php echo $i; ?>" 
                                       id="star<?php echo $i; ?>"
                                       <?php echo ($existing_review && $existing_review['rating'] == $i) ? 'checked' : ''; ?>>
                                <label for="star<?php echo $i; ?>">☆</label>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Your Review</label>
                            <textarea class="form-control" 
                                      name="comment" 
                                      rows="4" 
                                      required><?php echo $existing_review ? htmlspecialchars($existing_review['comment']) : ''; ?></textarea>
                            <div class="form-text">
                                Share your experience with this product. What did you like or dislike?
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">
                                <?php echo $existing_review ? 'Update Review' : 'Submit Review'; ?>
                            </button>
                            <a href="orders.php" class="btn btn-secondary">Back to Orders</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.rating {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
}

.rating input {
    display: none;
}

.rating label {
    font-size: 30px;
    color: #ddd;
    cursor: pointer;
    padding: 5px;
}

.rating input:checked ~ label,
.rating label:hover,
.rating label:hover ~ label {
    color: #ffc107;
}

.rating input:checked + label:hover,
.rating input:checked ~ label:hover,
.rating label:hover ~ input:checked ~ label {
    color: #ffd700;
}
</style>

<script>
// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        document.querySelectorAll('.alert').forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});
</script>

<?php include 'includes/footer.php'; ?>