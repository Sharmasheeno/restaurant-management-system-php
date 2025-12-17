<?php
include 'header.php';

// Get counts
$user_count = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$product_count = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$order_count = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$pending_count = $conn->query("SELECT COUNT(*) as c FROM orders WHERE status='pending'")->fetch_assoc()['c'];

// Calculate Total Revenue (Completed Orders Only)
$revenue_query = $conn->query("SELECT SUM(total_price) as total FROM orders WHERE status='completed'");
$total_revenue = $revenue_query->fetch_assoc()['total'] ?? 0;

// Fetch Recent Orders (Limit 5)
$recent_orders = $conn->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark">Dashboard Overview</h2>
    <span class="text-muted"><?php echo date('l, F j, Y'); ?></span>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-body p-4 position-relative">
                <div class="d-flex justify-content-between align-items-start z-1 position-relative">
                    <div>
                        <p class="text-muted mb-1 text-uppercase small fw-bold">Total Revenue</p>
                        <h2 class="fw-bold text-success mb-0">$<?php echo number_format($total_revenue, 2); ?></h2>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle text-success">
                        <i class="fas fa-dollar-sign fa-lg"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-light border-0 py-2">
                <small class="text-muted"><i class="fas fa-chart-line text-success me-1"></i> Based on completed orders</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 text-uppercase small fw-bold">Pending Orders</p>
                        <h2 class="fw-bold text-warning mb-0"><?php echo $pending_count; ?></h2>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle text-warning">
                        <i class="fas fa-clock fa-lg"></i>
                    </div>
                </div>
            </div>
            <a href="orders.php" class="card-footer bg-light border-0 py-2 text-decoration-none text-muted small hover-primary">
                Manage Orders <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 text-uppercase small fw-bold">Total Products</p>
                        <h2 class="fw-bold text-primary mb-0"><?php echo $product_count; ?></h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                        <i class="fas fa-hamburger fa-lg"></i>
                    </div>
                </div>
            </div>
            <a href="products.php" class="card-footer bg-light border-0 py-2 text-decoration-none text-muted small hover-primary">
                View Inventory <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 text-uppercase small fw-bold">Total Customers</p>
                        <h2 class="fw-bold text-info mb-0"><?php echo $user_count; ?></h2>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded-circle text-info">
                        <i class="fas fa-users fa-lg"></i>
                    </div>
                </div>
            </div>
             <a href="users.php" class="card-footer bg-light border-0 py-2 text-decoration-none text-muted small hover-primary">
                View Users <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>

<!-- Recent Orders & Quick Actions -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Recent Orders</h5>
                <a href="orders.php" class="btn btn-sm btn-light rounded-pill">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $recent_orders->fetch_assoc()): ?>
                        <tr>
                            <td class="ps-4 fw-bold">#<?php echo $row['id']; ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                        <i class="fas fa-user small text-muted"></i>
                                    </div>
                                    <?php echo escape($row['username']); ?>
                                </div>
                            </td>
                            <td>$<?php echo number_format($row['total_price'], 2); ?></td>
                            <td>
                                <?php 
                                    $statusClass = 'bg-secondary';
                                    if($row['status'] == 'completed') $statusClass = 'bg-success';
                                    if($row['status'] == 'cancelled') $statusClass = 'bg-danger';
                                    if($row['status'] == 'pending') $statusClass = 'bg-warning text-dark';
                                ?>
                                <span class="badge <?php echo $statusClass; ?> rounded-pill px-2"><?php echo ucfirst($row['status']); ?></span>
                            </td>
                            <td class="text-muted small"><?php echo date('M j, H:i', strtotime($row['created_at'])); ?></td>
                            <td class="text-end pe-4">
                                <a href="orders.php" class="btn btn-sm btn-light rounded-circle shadow-sm"><i class="fas fa-eye text-primary"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3 px-4">
                <h5 class="fw-bold mb-0">Quick Actions</h5>
            </div>
            <div class="card-body p-4">
                <div class="d-grid gap-3">
                    <button class="btn btn-primary rounded-pill py-2" data-bs-toggle="modal" data-bs-target="#addProductModal" onclick="window.location.href='products.php'">
                        <i class="fas fa-plus-circle me-2"></i> Add New Product
                    </button>
                    <button class="btn btn-outline-secondary rounded-pill py-2" onclick="window.location.href='categories.php'">
                        <i class="fas fa-tags me-2"></i> Manage Categories
                    </button>
                    <button class="btn btn-outline-dark rounded-pill py-2" onclick="window.location.href='users.php'">
                        <i class="fas fa-user-shield me-2"></i> User Management
                    </button>
                </div>
            </div>
        </div>
        
         <!-- System Info -->
        <div class="card border-0 shadow-sm rounded-4 bg-primary text-white p-4">
            <h5 class="fw-bold">System Status</h5>
            <p class="mb-4 opacity-75">All systems operational.</p>
            <div class="d-flex justify-content-between mb-2">
                <span>Server Time</span>
                <span class="fw-bold"><?php echo date('H:i'); ?></span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Database</span>
                <span class="fw-bold text-success"><i class="fas fa-circle small me-1"></i> Connected</span>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
