<?php
include 'header.php';

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $order_id);
    $stmt->execute();
    
    set_flash_message('success', 'Order status updated.');
    header("Location: orders.php");
    exit;
}

$orders = $conn->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark">Manage Orders</h2>
    <div>
        <button class="btn btn-white shadow-sm rounded-pill"><i class="fas fa-filter me-2"></i> Filter</button>
        <button class="btn btn-white shadow-sm rounded-pill"><i class="fas fa-download me-2"></i> Export</button>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Order ID</th>
                        <th>Customer</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Date Placed</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $orders->fetch_assoc()): ?>
                    <tr>
                        <td class="ps-4 fw-bold text-primary">#<?php echo $row['id']; ?></td>
                        <td>
                             <div class="d-flex align-items-center">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                    <span class="fw-bold text-muted small"><?php echo strtoupper(substr($row['username'], 0, 1)); ?></span>
                                </div>
                                <?php echo escape($row['username']); ?>
                            </div>
                        </td>
                        <td class="fw-bold">$<?php echo number_format($row['total_price'], 2); ?></td>
                        <td>
                            <?php
                            $badge_class = 'bg-secondary';
                            if ($row['status'] == 'completed') $badge_class = 'bg-success';
                            if ($row['status'] == 'pending') $badge_class = 'bg-warning text-dark';
                            if ($row['status'] == 'cancelled') $badge_class = 'bg-danger';
                            ?>
                            <span class="badge <?php echo $badge_class; ?> rounded-pill px-3 py-2"><?php echo ucfirst($row['status']); ?></span>
                        </td>
                        <td class="text-muted small"><?php echo date('M j, Y g:i A', strtotime($row['created_at'])); ?></td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-light rounded-circle shadow-sm" data-bs-toggle="modal" data-bs-target="#orderModal<?php echo $row['id']; ?>">
                                <i class="fas fa-eye text-primary"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- View Order Modal -->
                    <div class="modal fade" id="orderModal<?php echo $row['id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content rounded-4 border-0 shadow">
                                <div class="modal-header border-0">
                                    <h5 class="modal-title fw-bold">Order Details #<?php echo $row['id']; ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="d-flex justify-content-between mb-4 bg-light p-3 rounded-3">
                                        <div>
                                            <small class="text-muted d-block">Customer Name</small>
                                            <span class="fw-bold"><?php echo escape($row['username']); ?></span>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Order Date</small>
                                            <span class="fw-bold"><?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?></span>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Payment Method</small>
                                            <span class="fw-bold">Cash on Delivery</span>
                                        </div>
                                    </div>
                                    
                                    <h6 class="fw-bold mb-3">Order Items</h6>
                                    <table class="table table-borderless">
                                        <thead class="text-muted border-bottom"><tr><th>Item</th><th>Qty</th><th class="text-end">Price</th></tr></thead>
                                        <tbody>
                                            <?php
                                            $oid = $row['id'];
                                            $items = $conn->query("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = $oid");
                                            while($item = $items->fetch_assoc()):
                                                $img = $item['image'] && filter_var($item['image'], FILTER_VALIDATE_URL) ? $item['image'] : ( $item['image'] ? '../assets/images/'.$item['image'] : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=50');
                                            ?>
                                            <tr class="align-middle border-bottom">
                                                <td class="d-flex align-items-center gap-2 py-3">
                                                    <img src="<?php echo $img; ?>" width="40" height="40" class="rounded">
                                                    <?php echo escape($item['name']); ?>
                                                </td>
                                                <td class="py-3"><?php echo $item['quantity']; ?></td>
                                                <td class="text-end py-3 fw-bold">$<?php echo number_format($item['price'], 2); ?></td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="2" class="text-end pt-3 text-muted">Total Amount</td>
                                                <td class="text-end pt-3 fw-bold fs-5 text-primary">$<?php echo number_format($row['total_price'], 2); ?></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    
                                    <hr class="my-4">
                                    
                                    <form action="orders.php" method="POST" class="d-flex align-items-center justify-content-between p-3 bg-light rounded-3">
                                        <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="bg-white p-2 rounded-circle shadow-sm"><i class="fas fa-tasks text-primary"></i></div>
                                            <span class="fw-bold">Update Order Status</span>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <select name="status" class="form-select border-0 shadow-sm" style="width: 150px;">
                                                <option value="pending" <?php echo $row['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="completed" <?php echo $row['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                <option value="cancelled" <?php echo $row['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                            </select>
                                            <button type="submit" name="update_status" class="btn btn-primary shadow-sm px-4 rounded-pill">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
