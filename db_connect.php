<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
$defaultDbUrl = 'mysql://root:huUZkhNoVmhYUuaOsuIsNazvulzVFeVH@centerbeam.proxy.rlwy.net:34333/railway';
$dbUrl = getenv('DB_URL') ?: $defaultDbUrl;

$parsedUrl = parse_url($dbUrl);
if ($parsedUrl === false || !isset($parsedUrl['host'])) {
    die('Invalid DB_URL format. Expected: mysql://user:pass@host:port/dbname');
}

$host = $parsedUrl['host'];
$port = $parsedUrl['port'] ?? 3306;
$dbname = isset($parsedUrl['path']) ? ltrim($parsedUrl['path'], '/') : '';
$username = $parsedUrl['user'] ?? '';
$password = $parsedUrl['pass'] ?? '';

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create session ID for cart if not exists
    if (!isset($_SESSION['cart_session'])) {
        $_SESSION['cart_session'] = bin2hex(random_bytes(16));
    }
    
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// ============================================
// UPDATED CART FUNCTIONS with NEW column names
// ============================================

/**
 * Get total number of items in cart
 */
function getCartCount($pdo) {
    if (!isset($_SESSION['cart_session'])) {
        return 0;
    }
    try {
        $stmt = $pdo->prepare("SELECT COALESCE(SUM(quantity), 0) as total FROM cart WHERE session_id = ?");
        $stmt->execute([$_SESSION['cart_session']]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    } catch (Exception $e) {
        return 0;
    }
}

/**
 * Add item to cart
 */
function addToCart($pdo, $product_id, $quantity = 1) {
    $session_id = $_SESSION['cart_session'] ?? session_id();
    $user_id = $_SESSION['user_id'] ?? null;
    
    try {
        // Check if product exists in cart
        $stmt = $pdo->prepare("SELECT cart_id, quantity FROM cart WHERE product_id = ? AND session_id = ?");
        $stmt->execute([$product_id, $session_id]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            $new_quantity = $existing['quantity'] + $quantity;
            $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ?");
            return $stmt->execute([$new_quantity, $existing['cart_id']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO cart (user_id, session_id, product_id, quantity) VALUES (?, ?, ?, ?)");
            return $stmt->execute([$user_id, $session_id, $product_id, $quantity]);
        }
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Get all items in cart with product details
 */
function getCartItems($pdo) {
    if (!isset($_SESSION['cart_session'])) {
        return [];
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT c.*, p.product_name as name, p.price, p.image_url, p.description 
            FROM cart c 
            JOIN products p ON c.product_id = p.product_id 
            WHERE c.session_id = ?
        ");
        $stmt->execute([$_SESSION['cart_session']]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Update cart item quantity
 */
function updateCartQuantity($pdo, $cart_id, $quantity) {
    try {
        if ($quantity <= 0) {
            return removeFromCart($pdo, $cart_id);
        } else {
            $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ?");
            return $stmt->execute([$quantity, $cart_id]);
        }
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Remove item from cart
 */
function removeFromCart($pdo, $cart_id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM cart WHERE cart_id = ?");
        return $stmt->execute([$cart_id]);
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Clear entire cart
 */
function clearCart($pdo) {
    if (!isset($_SESSION['cart_session'])) {
        return false;
    }
    
    try {
        $stmt = $pdo->prepare("DELETE FROM cart WHERE session_id = ?");
        return $stmt->execute([$_SESSION['cart_session']]);
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Calculate cart total
 */
function calculateCartTotal($pdo) {
    $items = getCartItems($pdo);
    $total = 0;
    foreach ($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}
