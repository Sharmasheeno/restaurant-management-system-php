<?php
include 'includes/header.php';

// Fetch Categories
$categories_result = $conn->query("SELECT * FROM categories");
$cats = $categories_result->fetch_all(MYSQLI_ASSOC);

// Fetch Products - Logic to allow filtering and searching
$category_id = isset($_GET['category_id']) ? $_GET['category_id'] : null;
$search = isset($_GET['q']) ? trim($_GET['q']) : null;

if ($category_id) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE category_id = ?");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} elseif ($search) {
    // Search logic
    $like_term = "%" . $search . "%";
    $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ?");
    $stmt->bind_param("ss", $like_term, $like_term);
    $stmt->execute();
    $products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $products = $conn->query("SELECT * FROM products")->fetch_all(MYSQLI_ASSOC);
}
?>

<!-- Restaurant Header/Banner -->
<div class="container mb-5">
    <div class="restaurant-header">
        <div class="restaurant-info-card">
            <h1>I'm lovin' it!</h1>
            <h2 class="fw-bold">McDonald's East London</h2>
            <div class="d-flex gap-3 my-3">
                <span class="btn btn-dark rounded-pill btn-sm"><i class="fas fa-motorcycle"></i> 20-30 min</span>
                <span class="btn btn-primary rounded-pill btn-sm">4.3 <i class="fas fa-star text-white"></i></span>
                <span class="badge text-muted pt-1">Minimum Order: 12 GBP</span>
            </div>
            <p class="text-success"><i class="fas fa-clock"></i> Open until 3:00 AM</p>
        </div>
        <!-- Right side image (Burger) -->
        <img src="https://pngimg.com/d/burger_sandwich_PNG96777.png" class="position-absolute end-0 bottom-0 d-none d-lg-block" style="height: 350px; margin-right: 50px; z-index: 2;">
    </div>
</div>

<!-- Search & Filter Bar -->
<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">All Offers from McDonald's East London</h3>
        <div class="input-group w-25">
             <span class="input-group-text bg-white border-end-0 rounded-start-pill"><i class="fas fa-search"></i></span>
             <input type="text" class="form-control border-start-0 rounded-end-pill" placeholder="Search from menu...">
        </div>
    </div>

    <!-- Categories Tab -->
    <ul class="nav nav-pills mb-4" id="pills-tab">
        <li class="nav-item">
            <a class="nav-link <?php echo !$category_id ? 'active' : ''; ?> rounded-pill border fw-bold me-2 px-4 py-2" href="menu.php">Offers</a>
        </li>
        <?php foreach($cats as $cat): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo $category_id == $cat['id'] ? 'active' : ''; ?> rounded-pill border fw-bold me-2 px-4 py-2" href="menu.php?category_id=<?php echo $cat['id']; ?>">
                    <?php echo escape($cat['name']); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- Product Grid (Horizontal Cards) -->
    <h2 class="fw-bold mb-4 gradient-text text-primary"><?php echo $category_id ? 'Category Items' : 'Burgers'; ?></h2>
    
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($products as $product): 
            $img = get_project_image_url($product['image']);
        ?>
        <div class="col">
            <div class="card h-100 shadow-sm rounded-4 border p-3 position-relative bg-white">
                <div class="row g-0 align-items-center h-100">
                    <div class="col-8">
                        <h5 class="card-title fw-bold mb-1"><?php echo escape($product['name']); ?></h5>
                        <p class="card-text text-muted small mb-2 text-truncate"><?php echo escape(substr($product['description'], 0, 40)); ?></p>
                        <h5 class="fw-bold">GBP <?php echo number_format($product['price'], 2); ?></h5>
                    </div>
                    <div class="col-4">
                        <img src="<?php echo $img; ?>" class="img-fluid rounded-3" style="height: 80px; width:100%; object-fit: cover;" onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=200'">
                    </div>
                </div>
                
                <!-- Add Button Overlay -->
                <form action="cart.php" method="POST">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <button type="submit" class="btn btn-light rounded-circle shadow position-absolute bottom-0 end-0 m-3" style="width: 40px; height: 40px;">
                        <i class="fas fa-plus text-primary"></i>
                    </button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
