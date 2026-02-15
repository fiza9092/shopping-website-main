<?php
require_once 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Get all orders for this user
$stmt = $pdo->prepare("
    SELECT * FROM orders 
    WHERE user_id = ? 
    ORDER BY order_date DESC
");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

$cart_count = getCartCount($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - TechStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <!-- Copy navigation from index.php with user menu -->
    
    <div class="container py-5">
        <h2 class="mb-4">My Orders</h2>
        
        <?php if (empty($orders)): ?>
            <div class="text-center py-5">
                <i class="bi bi-box display-1 text-muted"></i>
                <h3 class="mt-3">No orders yet</h3>
                <p class="text-muted">You haven't placed any orders yet.</p>
                <a href="products.php" class="btn btn-primary">
                    <i class="bi bi-shop"></i> Start Shopping
                </a>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($orders as $order): ?>
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong>Order #<?php echo $order['order_number']; ?></strong>
                                <span class="badge bg-<?php echo $order['status'] == 'pending' ? 'warning' : 'success'; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="mb-1">
                                <small class="text-muted">Date: <?php echo date('M d, Y', strtotime($order['order_date'])); ?></small>
                            </p>
                            <p class="mb-1">
                                <strong>Total:</strong> $<?php echo number_format($order['total_amount'], 2); ?>
                            </p>
                            <p class="mb-1">
                                <strong>Payment:</strong> <?php echo $order['payment_method']; ?>
                            </p>
                            <p class="mb-0">
                                <small>Shipping to: <?php echo $order['shipping_address']; ?></small>
                            </p>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="order-details.php?order=<?php echo $order['order_number']; ?>" class="btn btn-sm btn-outline-primary">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>