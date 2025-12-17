<?php
include 'includes/header.php';
?>

<!-- Container is fluid or constrained depending on section, but our header closes container-fluid.
     Let's start a new container for the content -->
<div class="container">
    
    <!-- Hero Section -->
    <div class="hero-wrapper">
        <div class="row align-items-center position-relative z-1">
            <div class="col-lg-6">
                <p class="hero-subtitle">Order Restaurant food, takeaway and groceries.</p>
                <h1 class="hero-title">Feast Your Senses,<br><span style="color: var(--primary-color);">Fast and Fresh</span></h1>
                
                <div class="mt-4">
                    <p class="mb-2 small">Enter postcode to see what delivers</p>
                    <form action="menu.php" method="GET" class="search-box-hero">
                        <input type="text" name="q" placeholder="Search food (e.g. Burger)">
                        <button type="submit">Search</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- Online Image for Hero -->
         <div class="hero-image-container d-none d-lg-block">
             <img src="https://images.unsplash.com/photo-1541745537411-b8046dc6d66c?w=600" alt="Happy Customer" style="border-radius: 20px;"> 
         </div>
    </div>

    <!-- Exclusive Deals -->
    <div class="d-flex justify-content-between align-items-center mt-5 mb-4">
        <h3 class="section-title my-0">Up to -40% 🛍️ Order.uk exclusive deals</h3>
        <div class="d-flex gap-3">
            <a href="menu.php?q=Vegan" class="btn btn-outline-secondary rounded-pill px-4">Vegan</a>
            <a href="menu.php?q=Sushi" class="btn btn-outline-secondary rounded-pill px-4">Sushi</a>
            <a href="menu.php?q=Pizza" class="btn btn-outline-warning rounded-pill px-4">Pizza & Fast food</a>
        </div>
    </div>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 text-white rounded-4 overflow-hidden position-relative">
                <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600" class="card-img" alt="..." style="height: 250px; object-fit: cover;">
                <div class="card-img-overlay d-flex flex-column justify-content-end p-4" style="background: linear-gradient(to top, black, transparent);">
                    <span class="badge bg-dark position-absolute top-0 end-0 m-3">-40%</span>
                    <p class="mb-0 text-warning small">Restaurant</p>
                    <h5 class="card-title fw-bold">Chef Burgers London</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 text-white rounded-4 overflow-hidden position-relative">
                <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600" class="card-img" alt="..." style="height: 250px; object-fit: cover;">
                <div class="card-img-overlay d-flex flex-column justify-content-end p-4" style="background: linear-gradient(to top, black, transparent);">
                    <span class="badge bg-dark position-absolute top-0 end-0 m-3">-20%</span>
                    <p class="mb-0 text-warning small">Restaurant</p>
                    <h5 class="card-title fw-bold">Grand Ai Cafe London</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 text-white rounded-4 overflow-hidden position-relative">
                <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600" class="card-img" alt="..." style="height: 250px; object-fit: cover;">
                <div class="card-img-overlay d-flex flex-column justify-content-end p-4" style="background: linear-gradient(to top, black, transparent);">
                    <span class="badge bg-dark position-absolute top-0 end-0 m-3">-17%</span>
                    <p class="mb-0 text-warning small">Restaurant</p>
                    <h5 class="card-title fw-bold">Butterbrot Café London</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories -->
    <h3 class="section-title">Order.uk Popular Categories 🤩</h3>
    <div class="row row-cols-2 row-cols-md-6 g-3">
        <?php
        $cats = $conn->query("SELECT * FROM categories LIMIT 6");
        while($cat = $cats->fetch_assoc()):
            // Use global helper
            $img = get_project_image_url($cat['image']);
        ?>
        <div class="col">
            <div class="category-card">
                <img src="<?php echo $img; ?>" class="category-img" onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=200'">
                <h6 class="fw-bold mb-1"><?php echo escape($cat['name']); ?></h6>
                <small class="text-muted">21 Restaurants</small>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <!-- Popular Restaurants -->
    <h3 class="section-title">Popular Restaurants</h3>
    <div class="row row-cols-2 row-cols-md-6 g-3 mb-5">
        <!-- Static Logos with online images -->
        <div class="col">
            <div class="p-3 rounded-4 text-center border">
                <img src="https://upload.wikimedia.org/wikipedia/commons/4/4b/McDonald%27s_logo.svg" height="80" onerror="this.src='https://placehold.co/200x80?text=McDonalds'">
                <h6 class="mt-3 fw-bold">McD</h6>
            </div>
        </div>
        <div class="col">
            <div class="p-3 rounded-4 text-center border">
                <img src="https://upload.wikimedia.org/wikipedia/commons/d/d2/Papa_John%27s_Pizza_logo.svg" height="80" onerror="this.src='https://placehold.co/200x80?text=Papa+Johns'">
                <h6 class="mt-3 fw-bold">Papa Johns</h6>
            </div>
        </div>
        <div class="col">
            <div class="p-3 rounded-4 text-center border">
                <img src="https://cdn.worldvectorlogo.com/logos/kfc-1.svg" height="80" onerror="this.src='https://placehold.co/200x80?text=KFC'">
                <h6 class="mt-3 fw-bold">KFC</h6>
            </div>
        </div>
        <div class="col">
            <div class="p-3 rounded-4 text-center border">
                <img src="https://cdn.worldvectorlogo.com/logos/burger-king-4.svg" height="80" onerror="this.src='https://placehold.co/200x80?text=Burger+King'">
                <h6 class="mt-3 fw-bold">Burger King</h6>
            </div>
        </div>
    </div>

    <!-- Marketing Banner -->
    <div class="bg-light p-5 rounded-4 d-flex align-items-center justify-content-between mb-5" style="background: #E8E8E8;">
        <div>
            <h2 class="display-5 fw-bold">Ordering is more<br><span style="color: var(--primary-color);">Personalised</span> & Instant</h2>
            <p class="lead">Download the Order.uk app for faster ordering</p>
            <div class="d-flex gap-2">
                <button class="btn btn-dark rounded-pill px-4"><i class="fab fa-apple"></i> App Store</button>
                <button class="btn btn-dark rounded-pill px-4"><i class="fab fa-google-play"></i> Google Play</button>
            </div>
        </div>
        <img src="https://images.unsplash.com/photo-1529156069896-8ba7a488e00c?w=600&removebg=true" height="300" class="d-none d-md-block rounded" style="object-fit:cover;">
    </div>

</div>

<?php include 'includes/footer.php'; ?>
