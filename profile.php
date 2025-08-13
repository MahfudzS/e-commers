<?php
session_start();
require_once 'config/database.php';
require_once 'includes/helper.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    
    $error = null;
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    }
    
    // Check if email already exists (excluding current user)
    if (!$error) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $_SESSION['user_id']]);
        if ($stmt->fetch()) {
            $error = "Email already in use";
        }
    }
    
    // Update profile if no errors
    if (!$error) {
        try {
            $stmt = $pdo->prepare("
                UPDATE users 
                SET full_name = ?, email = ?, phone = ?, address = ?
                WHERE id = ?
            ");
            $stmt->execute([$full_name, $email, $phone, $address, $_SESSION['user_id']]);
            $success = "Profile updated successfully!";
            
            // Refresh user data
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();
        } catch (PDOException $e) {
            $error = "Error updating profile";
        }
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    $password_error = null;
    
    // Verify current password
    if (!password_verify($current_password, $user['password'])) {
        $password_error = "Current password is incorrect";
    }
    // Check if new passwords match
    elseif ($new_password !== $confirm_password) {
        $password_error = "New passwords do not match";
    }
    // Validate password strength
    elseif (strlen($new_password) < 8) {
        $password_error = "Password must be at least 8 characters long";
    }
    
    if (!$password_error) {
        try {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashed_password, $_SESSION['user_id']]);
            $password_success = "Password changed successfully!";
        } catch (PDOException $e) {
            $password_error = "Error changing password";
        }
    }
}

include 'includes/header.php';

// Set timezone and format current date
date_default_timezone_set('UTC');
$current_date = date('Y-m-d H:i:s');
?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-4">
            <!-- Profile Card -->
            <div class="card mb-4">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-user-circle fa-5x text-primary"></i>
                    </div>
                    <h5 class="card-title"><?php echo htmlspecialchars($user['full_name']); ?></h5>
                    <p class="text-muted mb-1"><?php echo htmlspecialchars($user['username']); ?></p>
                    <p class="text-muted">
                        Member since <?php echo date('F Y', strtotime($user['created_at'])); ?>
                    </p>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Account Information</h6>
                    <p class="mb-2">
                        <small class="text-muted">Current Date and Time (UTC):</small><br>
                        <?php echo $current_date; ?>
                    </p>
                    <?php
                    // Get order statistics
                    $stmt = $pdo->prepare("
                        SELECT COUNT(*) as total_orders,
                               SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as completed_orders
                        FROM orders
                        WHERE user_id = ?
                    ");
                    $stmt->execute([$_SESSION['user_id']]);
                    $stats = $stmt->fetch();
                    ?>
                    <div class="mb-2">
                        <small class="text-muted">Total Orders:</small><br>
                        <?php echo $stats['total_orders']; ?>
                    </div>
                    <div>
                        <small class="text-muted">Completed Orders:</small><br>
                        <?php echo $stats['completed_orders']; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <!-- Profile Settings -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-4">Profile Settings</h5>
                    
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if (isset($success)): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" 
                                   value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                            <small class="text-muted">Username cannot be changed</small>
                        </div>

                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="full_name" name="full_name"
                                   value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone"
                                   value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Default Address</label>
                            <textarea class="form-control" id="address" name="address" 
                                      rows="3"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>

                        <button type="submit" name="update_profile" class="btn btn-primary">
                            Update Profile
                        </button>
                    </form>
                </div>
            </div>

            <!-- Change Password -->
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4">Change Password</h5>
                    
                    <?php if (isset($password_error)): ?>
                        <div class="alert alert-danger"><?php echo $password_error; ?></div>
                    <?php endif; ?>
                    
                    <?php if (isset($password_success)): ?>
                        <div class="alert alert-success"><?php echo $password_success; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="current_password" 
                                   name="current_password" required>
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="new_password" 
                                   name="new_password" required>
                        </div>

                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirm_password" 
                                   name="confirm_password" required>
                        </div>

                        <button type="submit" name="change_password" class="btn btn-warning">
                            Change Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>