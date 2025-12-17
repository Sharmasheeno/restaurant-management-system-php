<?php
include 'includes/header.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    
    if ($action == 'add' && $product_id > 0) {
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
        set_flash_message('success', 'Product added to cart!');
    } elseif ($action == 'update' && $product_id > 0) {
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        if ($quantity > 0) {
            $_SESSION['cart'][$product_id] = $quantity;
        } else {
            unset($_SESSION['cart'][$product_id]);
        }
        set_flash_message('success', 'Cart updated!');
    } elseif ($action == 'remove' && $product_id > 0) {
        unset($_SESSION['cart'][$product_id]);
        set_flash_message('success', 'Item removed from cart.');
    }
    
    // Refresh to prevent resubmission
    header("Location: cart.php");
    exit;
}

// Fetch products in cart
$cart_products = [];
$total_price = 0;

if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    // Warning: Directly putting ids in IN clause is generally safe if we ensure they are ints, 
    // but better practice is to map through intval
    $safe_ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
    
    $result = $conn->query("SELECT * FROM products WHERE id IN ($safe_ids)");
    while ($row = $result->fetch_assoc()) {
        $row['qty'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['price'] * $row['qty'];
        $total_price += $row['subtotal'];
        $cart_products[] = $row;
    }
}
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">Shopping Cart</h2>
        
        <?php if (empty($cart_products)): ?>
            <div class="alert alert-warning">Your cart is empty. <a href="menu.php">Go to Menu</a></div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped bg-white">
                    <thead class="table-dark">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_products as $product): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if ($product['image']): 
                                            $img_url = get_project_image_url($product['image']);
                                        ?>
                                            <img src="<?php echo $img_url; ?>" alt="" style="width: 50px; height: 50px; object-fit: cover;" class="me-3 rounded">
                                        <?php endif; ?>
                                        <a href="product.php?id=<?php echo $product['id']; ?>" class="text-decoration-none fw-bold text-dark">
                                            <?php echo escape($product['name']); ?>
                                        </a>
                                    </div>
                                </td>
                                <td>$<?php echo number_format($product['price'], 2); ?></td>
                                <td style="width: 150px;">
                                    <form action="cart.php" method="POST" class="d-flex">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <input type="number" name="quantity" value="<?php echo $product['qty']; ?>" min="1" class="form-control me-2">
                                        <button type="submit" class="btn btn-sm btn-outline-primary"><i class="fas fa-sync-alt"></i></button>
                                    </form>
                                </td>
                                <td>$<?php echo number_format($product['subtotal'], 2); ?></td>
                                <td>
                                    <form action="cart.php" method="POST">
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Remove</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Total:</td>
                            <td class="fw-bold fs-5">$<?php echo number_format($total_price, 2); ?></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="d-flex justify-content-between mt-3 mb-5">
                <a href="menu.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i> Continue Shopping</a>
                <a href="checkout.php" class="btn btn-success btn-lg">Proceed to Checkout <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
