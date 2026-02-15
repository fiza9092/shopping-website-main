<?php
require_once 'db_connect.php';

// Handle cart updates
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Update quantities
    if (isset($_POST['update_cart']) && isset($_POST['quantity'])) {
        foreach ($_POST['quantity'] as $cart_id => $quantity) {
            updateCartQuantity($pdo, $cart_id, $quantity);
        }
        header('Location: cart.php?updated=1');
        exit;
    }
    
    // Remove single item
    if (isset($_POST['remove_item']) && isset($_POST['cart_id'])) {
        removeFromCart($pdo, $_POST['cart_id']);
        header('Location: cart.php?removed=1');
        exit;
    }
    
    // Clear entire cart
    if (isset($_POST['clear_cart'])) {
        clearCart($pdo);
        header('Location: cart.php?cleared=1');
        exit;
    }
}

// Get cart data
$cart_items = getCartItems($pdo);
$cart_total = calculateCartTotal($pdo);
$cart_count = getCartCount($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - TechStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation -->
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
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="cart.php">
                            <i class="bi bi-cart"></i> Cart 
                            <span class="badge bg-primary"><?php echo $cart_count ?: 0; ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="checkout.php">Checkout</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="bi bi-person-circle"></i> <?php echo $_SESSION['user_name']; ?>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Cart Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="mb-4">Shopping Cart</h2>
            
            <?php if (isset($_GET['updated'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> Cart updated successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['removed'])): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-trash"></i> Item removed from cart!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['cleared'])): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="bi bi-cart-x"></i> Cart has been cleared!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if (empty($cart_items)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-cart-x display-1 text-muted"></i>
                    <h3 class="mt-3">Your cart is empty</h3>
                    <p class="text-muted">Looks like you haven't added any items to your cart yet.</p>
                    <a href="products.php" class="btn btn-primary btn-lg mt-3">
                        <i class="bi bi-shop"></i> Continue Shopping
                    </a>
                </div>
            <?php else: ?>
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-lg-8">
                            <?php foreach ($cart_items as $item): ?>
                            <div class="card mb-3">
                                <div class="row g-0">
                                    <div class="col-md-3">
                                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>" 
                                             class="img-fluid rounded-start" 
                                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                                             style="height: 150px; width: 100%; object-fit: cover;">
                                    </div>
                                    <div class="col-md-9">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-md-5">
                                                    <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                                                    <p class="card-text text-muted small">
                                                        $<?php echo number_format($item['price'], 2); ?> each
                                                    </p>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="input-group">
                                                        <span class="input-group-text">Qty</span>
                                                        <input type="number" 
                                                               name="quantity[<?php echo $item['cart_id']; ?>]" 
                                                               class="form-control" 
                                                               value="<?php echo $item['quantity']; ?>" 
                                                               min="1" 
                                                               max="10">
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <p class="h5 mb-0 text-primary">
                                                        $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                                    </p>
                                                </div>
                                                <div class="col-md-2 text-end">
                                                    <button type="submit" 
                                                            name="remove_item" 
                                                            value="1" 
                                                            class="btn btn-outline-danger btn-sm"
                                                            onclick="return confirm('Remove this item from cart?')">
                                                        <i class="bi bi-trash"></i> Remove
                                                    </button>
                                                    <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            
                            <div class="d-flex justify-content-between mt-3">
                                <a href="products.php" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left"></i> Continue Shopping
                                </a>
                                <div>
                                    <button type="submit" name="clear_cart" class="btn btn-outline-danger me-2"
                                            onclick="return confirm('Clear your entire cart?')">
                                        <i class="bi bi-cart-x"></i> Clear Cart
                                    </button>
                                    <button type="submit" name="update_cart" class="btn btn-outline-primary">
                                        <i class="bi bi-arrow-repeat"></i> Update Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Order Summary</h5>
                                    <hr>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal:</span>
                                        <span>$<?php echo number_format($cart_total, 2); ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Shipping:</span>
                                        <span class="text-success">Free</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Tax (10%):</span>
                                        <span>$<?php echo number_format($cart_total * 0.1, 2); ?></span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between mb-3">
                                        <strong>Total:</strong>
                                        <strong class="h4 text-primary">
                                            $<?php echo number_format($cart_total * 1.1, 2); ?>
                                        </strong>
                                    </div>
                                    <a href="checkout.php" class="btn btn-primary btn-lg w-100">
                                        <i class="bi bi-credit-card"></i> Proceed to Checkout
                                    </a>
                                </div>
                            </div>
                            
                            <div class="card mt-3">
                                <div class="card-body">
                                    <h6><i class="bi bi-shield-check text-success"></i> Secure Checkout</h6>
                                    <p class="small text-muted mb-0">
                                        Your payment information is encrypted and secure.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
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
                    <a href="#" class="text-white-50 me-2"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white-50 me-2"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="text-white-50 me-2"><i class="bi bi-instagram"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>