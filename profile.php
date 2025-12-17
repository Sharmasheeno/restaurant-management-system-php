<?php
include 'includes/header.php';
require_login();

$user_id = $_SESSION['user_id'];
$user_stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user = $user_stmt->get_result()->fetch_assoc();

// Fetch Orders
$orders = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");
?>

<div class="container mt-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body text-center p-5">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px; font-size: 2.5rem;">
                        <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                    </div>
                    <h3 class="fw-bold"><?php echo escape($user['username']); ?></h3>
                    <p class="text-muted"><?php echo escape($user['email']); ?></p>
                    <span class="badge bg-secondary rounded-pill px-3"><?php echo ucfirst($user['role']); ?></span>
                    
                    <hr class="my-4">
                    
                    <div class="d-grid gap-2 text-start">
                        <a href="profile.php" class="btn btn-light fw-bold text-primary"><i class="fas fa-list-alt me-2"></i> My Orders</a>
                        <a href="cart.php" class="btn btn-white text-dark"><i class="fas fa-shopping-basket me-2"></i> My Cart</a>
                        <a href="logout.php" class="btn btn-white text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm border-0 rounded-4 mt-4 bg-primary text-white p-4 position-relative overflow-hidden">
                <h4 class="fw-bold position-relative z-1">Get 50% Off<br>your next meal</h4>
                <p class="position-relative z-1 mb-4">Invite a friend to order and earn rewards.</p>
                <button class="btn btn-light rounded-pill px-4 position-relative z-1 fw-bold">Invite Friends</button>
                <i class="fas fa-gift position-absolute" style="font-size: 8rem; right: -20px; bottom: -20px; opacity: 0.2;"></i>
            </div>
        </div>
        
        <!-- Main Content (Orders) -->
        <div class="col-md-8">
            <h2 class="section-title mt-0">My Orders</h2>
            
            <?php if($orders->num_rows > 0): ?>
                <?php while($order = $orders->fetch_assoc()): 
                    $order_id = $order['id'];
                    $items = $conn->query("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE order_id = $order_id");
                ?>
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom-0 p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small">Order Placed</span>
                            <div class="fw-bold"><?php echo date('M j, Y', strtotime($order['created_at'])); ?></div>
                        </div>
                        <div>
                            <span class="text-muted small">Total</span>
                            <div class="fw-bold">$<?php echo number_format($order['total_price'], 2); ?></div>
                        </div>
                        <div>
                            <span class="text-muted small">Order #</span>
                            <div class="fw-bold"><?php echo $order['id']; ?></div>
                        </div>
                        <div>
                             <?php 
                                $statusClass = 'bg-secondary';
                                if($order['status'] == 'completed') $statusClass = 'bg-success';
                                if($order['status'] == 'cancelled') $statusClass = 'bg-danger';
                                if($order['status'] == 'pending') $statusClass = 'bg-warning text-dark';
                            ?>
                            <span class="badge <?php echo $statusClass; ?> rounded-pill px-3"><?php echo ucfirst($order['status']); ?></span>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <?php while($item = $items->fetch_assoc()): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="fas fa-utensils text-muted"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold"><?php echo escape($item['name']); ?></h6>
                                        <small class="text-muted">Qty: <?php echo $item['quantity']; ?></small>
                                    </div>
                                </div>
                                <span class="fw-bold">$<?php echo number_format($item['price'], 2); ?></span>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <div class="card-footer bg-light p-3 text-end border-top-0 rounded-bottom-4">
                         <button class="btn btn-outline-primary btn-sm rounded-pill">View Invoice</button> 
                         <button class="btn btn-primary btn-sm rounded-pill ms-2">Reorder</button>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-cart-2130356-1800917.png" height="200" alt="No Orders">
                    <h4 class="mt-4">No orders yet</h4>
                    <p class="text-muted">Looks like you haven't laid your hands on our delicious food yet.</p>
                    <a href="menu.php" class="btn btn-primary rounded-pill px-4 mt-2">Start Ordering</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
