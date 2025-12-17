<?php
include 'includes/header.php';
require_login();

$user_id = $_SESSION['user_id'];
$orders = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");
?>

<div class="container mt-5">
    <h2 class="mb-4 text-primary fw-bold">My Orders</h2>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <?php if ($orders->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="p-3">Order ID</th>
                            <th class="p-3">Date</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 text-end">Total Amount</th>
                            <th class="p-3 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $orders->fetch_assoc()): ?>
                            <tr>
                                <td class="p-3 fw-bold">#<?php echo $order['id']; ?></td>
                                <td class="p-3 text-muted"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                <td class="p-3">
                                    <?php 
                                        $statusClass = 'bg-secondary';
                                        if($order['status'] == 'completed') $statusClass = 'bg-success';
                                        if($order['status'] == 'pending') $statusClass = 'bg-warning text-dark';
                                        if($order['status'] == 'cancelled') $statusClass = 'bg-danger';
                                    ?>
                                    <span class="badge <?php echo $statusClass; ?> rounded-pill px-3"><?php echo ucfirst($order['status']); ?></span>
                                </td>
                                <td class="p-3 text-end fw-bold">$<?php echo number_format($order['total_price'], 2); ?></td>
                                <td class="p-3 text-end">
                                    <button class="btn btn-sm btn-outline-primary rounded-pill">View Details</button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="p-5 text-center">
                <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No orders found</h4>
                <a href="menu.php" class="btn btn-primary mt-3 rounded-pill">Start Ordering</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
