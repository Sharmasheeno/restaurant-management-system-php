<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order.uk - Gourmet Haven</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="index.php">
            Order<span style="color: var(--primary-color);">.uk</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Center Nav -->
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'menu.php' ? 'active' : ''; ?>" href="menu.php">Browse Menu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="offers.php">Special Offers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="orders.php">Track Order</a>
                </li>
            </ul>
        </div>

        <!-- Right Side: Login/User -->
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light rounded-circle shadow-sm" id="themeToggle">
                <i class="fas fa-moon"></i>
            </button>

             <a href="cart.php" class="btn btn-light rounded-pill position-relative">
                <i class="fas fa-shopping-basket"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
                </span>
            </a>

            <?php if (is_logged_in()): ?>
                <div class="dropdown">
                    <button class="btn btn-login dropdown-toggle" type="button" id="userMenu" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-2"></i> <?php echo escape($_SESSION['username']); ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                        <li><a class="dropdown-item" href="contact.php">Help & Support</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php if (is_admin()): ?>
                            <li><a class="dropdown-item" href="admin/index.php">Admin Panel</a></li>
                        <?php endif; ?>
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn btn-login">
                    <i class="fas fa-user me-2"></i> Login/Signup
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="container-fluid p-0">
    <div class="container mt-4">
        <?php echo display_flash_message('success'); ?>
        <?php echo display_flash_message('error'); ?>
    </div>
