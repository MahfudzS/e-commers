<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Determine if we're in the pages directory
$in_pages = strpos($_SERVER['PHP_SELF'], '/pages/') !== false;
$base_url = $in_pages ? '../' : '';

// Search and filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$where = [];
$params = [];

if($search) {
    $where[] = "p.name LIKE ?";
    $params[] = "%$search%";
}

if($category) {
    $where[] = "p.category_id = ?";
    $params[] = $category;
}

$where_clause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Store</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
    <link rel="shortcut icon" href="<?php echo $base_url; ?>assets/images/logo/Pojok_Lokal.ico">
    <link rel="preload" href="<?php echo $base_url; ?>assets/images/logo/Pojok_Lokal.png" as="image">
    <link rel="preload" href="<?php echo $base_url; ?>assets/images/logo/Pojok_Lokal.png" as="image">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #007bff;
            --secondary-color: #6c757d;
            --background-color: #f8f9fa;
            --card-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        body {
            background-color: var(--background-color);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            background: white !important;
        }

        .navbar-brand {
            font-weight: bold;
            color: var(--primary-color) !important;
            font-size: 1.5rem;
        }

        .nav-link {
            color: var(--secondary-color) !important;
            border-radius: 20px;
            padding: 8px 16px !important;
            transition: all 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            background-color: var(--primary-color);
            color: white !important;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .btn {
            border-radius: 20px;
            padding: 8px 20px;
        }

        .product-card {
            height: 100%;
        }

        .product-card img {
            border-radius: 15px 15px 0 0;
            height: 200px;
            object-fit: cover;
        }

        .search-form {
            position: relative;
        }

        .search-form input {
            border-radius: 20px;
            padding-left: 40px;
            border: 1px solid #ddd;
        }

        .search-form i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary-color);
        }

        .cart-icon {
            position: relative;
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            padding: 4px 8px;
            font-size: 0.7rem;
        }

        .main-content {
            flex: 1;
            padding: 30px 0;
        }

        /* Custom container for better readability */
        @media (min-width: 1400px) {
            .container {
                max-width: 1200px;
            }
        }
        /* Logo styles */
        .navbar-brand img {
            height: 30px;
            width: auto;
            transition: transform 0.3s ease;
        }

        .navbar-brand img:hover {
            transform: scale(1.05);
        }

        .footer-logo {
            margin-bottom: 1.5rem;
        }

        .footer-logo img {
            height: 30px;
            width: auto;
            opacity: 0.9;
            transition: opacity 0.3s ease;
        }

        .footer-logo img:hover {
            opacity: 1;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .navbar-brand img {
                height: 30px;
            }
            
            .footer-logo img {
                height: 45px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="<?php echo $base_url; ?>index.php">
                <img src="<?php echo $base_url; ?>assets/images/logo/Pojok_Lokal.png" alt="Store Logo" class="img-fluid">Pojok Lokal
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="<?php echo $base_url; ?>index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>" href="<?php echo $base_url; ?>products.php">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>" href="<?php echo $base_url; ?>categories.php">Kategori</a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center">
                    <form class="search-form me-3" action="products.php" method="GET">
                        <i class="fas fa-search"></i>
                        <input class="form-control" type="search" name="search" placeholder="Cari produk..." value="<?php echo htmlspecialchars($search); ?>">
                    </form>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="cart.php" class="nav-link me-3 cart-icon">
                            <i class="fas fa-shopping-cart"></i>
                            <?php
                            $stmt = $pdo->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ?");
                            $stmt->execute([$_SESSION['user_id']]);
                            $cart_count = $stmt->fetchColumn();
                            if($cart_count > 0):
                            ?>
                            <span class="cart-badge"><?php echo $cart_count; ?></span>
                            <?php endif; ?>
                        </a>
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-2"></i><?php echo htmlspecialchars($_SESSION['username']); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?php echo $base_url; ?>profile.php"><i class="fas fa-user-circle me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item" href="<?php echo $base_url; ?>orders.php"><i class="fas fa-shopping-bag me-2"></i>Orders</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?php echo $base_url; ?>logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-primary me-2">Login</a>
                        <a href="register.php" class="btn btn-primary">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    <div class="main-content">