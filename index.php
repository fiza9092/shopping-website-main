<?php
require_once 'db_connect.php';

// CORRECTED: Fetch products from database
$stmt = $pdo->query("SELECT * FROM products LIMIT 4");
$featured_products = $stmt->fetchAll();

// CORRECTED: Get cart count
$cart_count = getCartCount($pdo);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Replace the navigation section with this -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-shop"></i> TechStore
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>" href="products.php">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'cart.php' ? 'active' : ''; ?>" href="cart.php">
                        <i class="bi bi-cart"></i> Cart 
                        <span class="badge bg-primary"><?php echo $cart_count ?: 0; ?></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'checkout.php' ? 'active' : ''; ?>" href="checkout.php">Checkout</a>
                </li>
                
                <!-- USER MENU - Add this part -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['user_name']; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="my-orders.php"><i class="bi bi-box"></i> My Orders</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light btn-sm px-3 ms-2" href="login.php">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold">Welcome to TechStore</h1>
                    <p class="lead">Discover the latest technology products at unbeatable prices. Shop now and enjoy
                        free shipping on orders over $50!</p>
                    <a href="products.php" class="btn btn-primary btn-lg">Shop Now</a>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=600" alt="Tech products"
                        class="img-fluid rounded">
                </div>
            </div>
        </div>
    </section>

<!-- Featured Products -->
<section class="featured-products py-5">
    <div class="container">
        <h2 class="text-center mb-4">Featured Products</h2>
        <div class="row g-4">
            <?php if (empty($featured_products)): ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No products found. Please import the database.</p>
                </div>
            <?php else: ?>
                <?php foreach ($featured_products as $product): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card product-card h-100">
                        <img src="<?php echo $product['image_url']; ?>" 
                             class="card-img-top" 
                             alt="<?php echo $product['product_name']; ?>"
                             onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $product['product_name']; ?></h5>
                            <p class="card-text text-truncate"><?php echo $product['description']; ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 mb-0">$<?php echo number_format($product['price'], 2); ?></span>
                                <form method="POST" action="products.php" class="d-inline">
                                    <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                                    <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm">
                                        <i class="bi bi-cart-plus"></i> Add
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

    <!-- Features Section -->
    <section class="features bg-light py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <i class="bi bi-truck display-4 text-primary"></i>
                    <h4 class="mt-3">Free Shipping</h4>
                    <p>On orders over $50</p>
                </div>
                <div class="col-md-4 text-center">
                    <i class="bi bi-shield-check display-4 text-primary"></i>
                    <h4 class="mt-3">Secure Payment</h4>
                    <p>100% secure transactions</p>
                </div>
                <div class="col-md-4 text-center">
                    <i class="bi bi-arrow-repeat display-4 text-primary"></i>
                    <h4 class="mt-3">Easy Returns</h4>
                    <p>30-day return policy</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>TechStore</h5>
                    <p>Your one-stop shop for all tech needs.</p>
                </div>
                <div class="col-md-3">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white-50">About Us</a></li>
                        <li><a href="#" class="text-white-50">Contact</a></li>
                        <li><a href="#" class="text-white-50">FAQs</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Follow Us</h5>
                    <div class="social-links">
                        <a href="#" class="text-white-50 me-2"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white-50 me-2"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-white-50 me-2"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>