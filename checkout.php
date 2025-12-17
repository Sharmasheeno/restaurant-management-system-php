<?php
include 'includes/header.php';
require_login();

// Check if cart is empty
if (empty($_SESSION['cart'])) {
    redirect('menu.php');
}

// Calculate Total
$cart_items = $_SESSION['cart'];
$safe_ids = implode(',', array_map('intval', array_keys($cart_items))); // array_keys returns strings/ints

$total_price = 0;
$product_details = [];

if (!empty($cart_items)) {
    $result = $conn->query("SELECT * FROM products WHERE id IN ($safe_ids)");
    while ($row = $result->fetch_assoc()) {
        $row['qty'] = $cart_items[$row['id']];
        $total_price += $row['price'] * $row['qty'];
        $product_details[] = $row;
    }
}

// Global Image Fallback Logic used from functions.php

// Handle Order Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    
    // 1. Insert Order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, 'pending')");
    $stmt->bind_param("id", $user_id, $total_price);
    
    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;
        $stmt->close();
        
        // 2. Insert Order Items
        $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        
        foreach ($product_details as $item) {
            $stmt_item->bind_param("iiid", $order_id, $item['id'], $item['qty'], $item['price']);
            $stmt_item->execute();
        }
        $stmt_item->close();
        
        // 3. Clear Cart
        unset($_SESSION['cart']);
        
        set_flash_message('success', 'Order placed successfully! Order ID: #' . $order_id);
        echo "<script>window.location.href='index.php';</script>";
        exit;
    } else {
        $error = "Error placing order: " . $conn->error;
    }
}
?>

<div class="container mt-5">
    <div class="row g-5">
        <!-- Checkout Form -->
        <div class="col-md-7">
            <h2 class="section-title mt-0 text-primary"><i class="fas fa-clipboard-check me-2"></i>Checkout</h2>
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <form action="checkout.php" method="POST">
                    <h5 class="fw-bold mb-4">Delivery Address</h5>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label text-muted">Street Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-map-marker-alt text-primary"></i></span>
                            <input type="text" class="form-control border-start-0" id="address" placeholder="1234 Main St" required>
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="city" class="form-label text-muted">City</label>
                            <input type="text" class="form-control" id="city" required>
                        </div>
                        <div class="col-md-6">
                            <label for="zip" class="form-label text-muted">Postcode</label>
                            <input type="text" class="form-control" id="zip" required>
                        </div>
                    </div>
                    
                    <hr class="text-muted opacity-25">
                    
                    <h5 class="fw-bold mb-3 mt-4">Payment Options</h5>
                    <div class="d-flex gap-3">
                        <div class="form-check p-3 border rounded-3 w-100" style="background-color: var(--light-bg);">
                            <input id="cod" name="paymentMethod" type="radio" class="form-check-input" checked required>
                            <label class="form-check-label fw-bold d-block" for="cod">
                                <i class="fas fa-money-bill-wave text-success me-2"></i> Cash on Delivery
                                <small class="d-block text-muted fw-normal">Pay when you receive your order</small>
                            </label>
                        </div>
                        <div class="form-check p-3 border rounded-3 w-100 opacity-50" style="background-color: var(--light-bg);">
                            <input id="card" name="paymentMethod" type="radio" class="form-check-input" disabled>
                            <label class="form-check-label fw-bold d-block" for="card">
                                <i class="fab fa-cc-visa text-primary me-2"></i> Credit Card
                                <small class="d-block text-muted fw-normal">Coming Soon</small>
                            </label>
                        </div>
                    </div>

                    <button class="btn btn-warning w-100 py-3 mt-4 rounded-pill fw-bold fs-5 shadow-sm text-white" type="submit">
                        Confirm & Pay Used: $<?php echo number_format($total_price, 2); ?>
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Order Summary -->
        <div class="col-md-5">
            <h4 class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-primary fw-bold">Your Order</span>
                <span class="badge bg-primary rounded-pill"><?php echo count($product_details); ?> items</span>
            </h4>
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <ul class="list-group list-group-flush">
                    <?php foreach ($product_details as $item): 
                         $img = get_project_image_url($item['image']);
                    ?>
                        <li class="list-group-item d-flex gap-3 align-items-center p-3">
                            <img src="<?php echo $img; ?>" class="rounded-3" style="width: 60px; height: 60px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <h6 class="my-0 fw-bold"><?php echo escape($item['name']); ?></h6>
                                <small class="text-muted d-block text-truncate" style="max-width: 150px;"><?php echo escape($item['description']); ?></small>
                            </div>
                            <div class="text-end">
                                <span class="text-muted small">x<?php echo $item['qty']; ?></span>
                                <span class="d-block fw-bold text-primary">$<?php echo number_format($item['price'] * $item['qty'], 2); ?></span>
                            </div>
                        </li>
                    <?php endforeach; ?>
                    <li class="list-group-item bg-light p-4">
                        <div class="d-flex justify-content-between mb-2">
                             <span class="text-muted">Subtotal</span>
                             <strong>$<?php echo number_format($total_price, 2); ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                             <span class="text-muted">Delivery Fee</span>
                             <strong class="text-success">Free</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="h5 fw-bold">Total</span>
                            <span class="h5 fw-bold text-primary">$<?php echo number_format($total_price, 2); ?></span>
                        </div>
                    </li>
                </ul>
            </div>
            
            <a href="menu.php" class="btn btn-outline-secondary w-100 mt-3 rounded-pill">
                <i class="fas fa-arrow-left me-2"></i> Add more items
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
