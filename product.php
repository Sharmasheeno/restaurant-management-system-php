<?php
include 'includes/header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('menu.php');
}

$product_id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo '<div class="alert alert-danger container mt-5">Product not found.</div>';
    include 'includes/footer.php';
    exit;
}

$product = $result->fetch_assoc();

// Local function removed, using global get_project_image_url from functions.php
$img = get_project_image_url($product['image']);
?>

<div class="container mt-5">
    <div class="card border-0 shadow rounded-4 overflow-hidden">
        <div class="row g-0">
            <div class="col-md-6 position-relative">
                <img src="<?php echo $img; ?>" class="img-fluid w-100 h-100" style="object-fit: cover; min-height: 500px;" alt="<?php echo escape($product['name']); ?>">
                <div class="position-absolute top-0 start-0 m-4">
                    <a href="menu.php" class="btn btn-light rounded-circle shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-md-6 p-5 d-flex flex-column justify-content-center">
                <span class="badge bg-warning text-dark align-self-start mb-2 px-3 py-2 rounded-pill">Best Seller</span>
                <h1 class="display-4 fw-bold mb-3"><?php echo escape($product['name']); ?></h1>
                
                <h2 class="text-primary fw-bold mb-4">$<?php echo number_format($product['price'], 2); ?></h2>
                
                <p class="lead text-muted mb-5"><?php echo nl2br(escape($product['description'])); ?></p>
                
                <form action="cart.php" method="POST" class="mt-auto">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    
                    <div class="d-flex align-items-center gap-3">
                        <div class="input-group w-auto rounded-pill border overflow-hidden">
                            <button class="btn btn-light bg-white border-0 px-3" type="button" onclick="this.nextElementSibling.stepDown()"><i class="fas fa-minus"></i></button>
                            <input type="number" class="form-control text-center border-0" name="quantity" value="1" min="1" max="10" style="width: 60px;">
                            <button class="btn btn-light bg-white border-0 px-3" type="button" onclick="this.previousElementSibling.stepUp()"><i class="fas fa-plus"></i></button>
                        </div>
                        
                        <button type="submit" class="btn btn-secondary btn-lg rounded-pill px-5 flex-grow-1">
                            Add to Cart
                        </button>
                    </div>
                </form>
                
                <div class="mt-4 pt-4 border-top">
                    <div class="row text-center">
                        <div class="col">
                            <i class="fas fa-star text-warning mb-2"></i>
                            <p class="small text-muted mb-0">4.8 Rating</p>
                        </div>
                        <div class="col border-start">
                            <i class="fas fa-fire text-danger mb-2"></i>
                            <p class="small text-muted mb-0">200+ Kcal</p>
                        </div>
                        <div class="col border-start">
                            <i class="fas fa-clock text-info mb-2"></i>
                            <p class="small text-muted mb-0">20-30 min</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Similar Products could go here -->
</div>

<?php include 'includes/footer.php'; ?>
