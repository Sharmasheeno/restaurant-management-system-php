<?php
include 'includes/header.php';

// Fetch random products as "Special Offers"
$offers = $conn->query("SELECT * FROM products ORDER BY RAND() LIMIT 6");
?>

<div class="container mt-5">
    <div class="text-center mb-5">
        <span class="badge bg-danger rounded-pill px-3 py-2 mb-2">Limited Time</span>
        <h1 class="fw-bold">Special Offers</h1>
        <p class="text-muted">Grab these deals before they are gone!</p>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php while ($product = $offers->fetch_assoc()): 
            $img = get_project_image_url($product['image']);
        ?>
        <div class="col">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="position-relative">
                    <img src="<?php echo $img; ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <span class="badge bg-danger position-absolute top-0 end-0 m-3">-20% OFF</span>
                </div>
                <div class="card-body text-center p-4">
                    <h5 class="card-title fw-bold"><?php echo escape($product['name']); ?></h5>
                    <p class="text-muted small"><?php echo escape(substr($product['description'], 0, 50)); ?>...</p>
                    
                    <div class="d-flex justify-content-center align-items-center gap-2 mb-3">
                        <span class="text-decoration-line-through text-muted">$<?php echo number_format($product['price'] * 1.2, 2); ?></span>
                        <span class="h4 text-danger fw-bold mb-0">$<?php echo number_format($product['price'], 2); ?></span>
                    </div>
                    
                    <form action="cart.php" method="POST">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <button class="btn btn-warning w-100 rounded-pill fw-bold text-white">Order Now</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
