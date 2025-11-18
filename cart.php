<?php
include 'config.php';
$page_title = "Shopping Cart - " . SITE_NAME;
include 'header.php';

// Check if user is logged in
if (!isLoggedIn()) {
    $_SESSION['redirect_url'] = 'cart.php';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['quantities'] as $cart_id => $quantity) {
            if ($quantity > 0) {
                $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
                $stmt->execute([$quantity, $cart_id, $user_id]);
            } else {
                $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
                $stmt->execute([$cart_id, $user_id]);
            }
        }
        $success = "Cart updated successfully!";
    }
    
    if (isset($_POST['remove_item'])) {
        $cart_id = $_POST['cart_id'];
        $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt->execute([$cart_id, $user_id]);
        $success = "Item removed from cart!";
    }
    
    if (isset($_POST['clear_cart'])) {
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $success = "Cart cleared successfully!";
    }
}

// Get cart items
$cart_items = $pdo->prepare("
    SELECT c.*, p.name, p.price, p.sale_price, p.image, p.stock_quantity, 
           (COALESCE(p.sale_price, p.price) * c.quantity) as item_total
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$cart_items->execute([$user_id]);
$cart_items = $cart_items->fetchAll();

// Calculate totals
$subtotal = 0;
foreach ($cart_items as $item) {
    $price = $item['sale_price'] ?: $item['price'];
    $subtotal += $price * $item['quantity'];
}
$shipping = $subtotal > 100 ? 0 : 15;
$tax = $subtotal * 0.08; // 8% tax
$total = $subtotal + $shipping + $tax;
?>

<!-- Hero Section -->
<section class="hero-section" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); padding: 80px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4 text-white">Your Shopping Cart</h1>
                <p class="lead mb-4 text-white">Review your selected items and proceed to checkout</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="products.php" class="btn btn-light btn-lg">
                        <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                    </a>
                    <?php if (!empty($cart_items)): ?>
                        <a href="checkout.php" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <i class="fas fa-shopping-cart fa-10x text-white opacity-75"></i>
            </div>
        </div>
    </div>
</section>

<!-- Cart Items -->
<section class="py-5">
    <div class="container">
        <?php if (isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (empty($cart_items)): ?>
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-5x text-muted mb-4"></i>
                <h3 class="text-muted">Your cart is empty</h3>
                <p class="text-muted mb-4">Start adding some amazing bicycles to your cart!</p>
                <a href="products.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-bicycle me-2"></i>Browse Products
                </a>
            </div>
        <?php else: ?>
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="fas fa-shopping-cart me-2 text-primary"></i>
                                    Shopping Cart (<?php echo count($cart_items); ?> items)
                                </h5>
                                <form method="POST" class="d-inline">
                                    <button type="submit" name="clear_cart" class="btn btn-outline-danger btn-sm" 
                                            onclick="return confirm('Are you sure you want to clear your entire cart?')">
                                        <i class="fas fa-trash me-1"></i>Clear Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <form method="POST" id="cartForm">
                                <?php foreach ($cart_items as $item): 
                                    $price = $item['sale_price'] ?: $item['price'];
                                    $item_total = $price * $item['quantity'];
                                ?>
                                <div class="cart-item border-bottom p-4">
                                    <div class="row align-items-center">
                                        <div class="col-md-2">
                                            <img src="https://images.unsplash.com/photo-1485965120184-e220f721d03e?w=150&h=150&fit=crop&q=80" 
                                                 class="img-fluid rounded" alt="<?php echo $item['name']; ?>">
                                        </div>
                                        <div class="col-md-4">
                                            <h6 class="fw-bold mb-1"><?php echo $item['name']; ?></h6>
                                            <p class="text-muted small mb-2">In Stock: <?php echo $item['stock_quantity']; ?></p>
                                            <div class="price-info">
                                                <?php if ($item['sale_price']): ?>
                                                    <span class="h6 text-primary fw-bold">$<?php echo number_format($item['sale_price'], 2); ?></span>
                                                    <span class="text-muted text-decoration-line-through small ms-2">$<?php echo number_format($item['price'], 2); ?></span>
                                                <?php else: ?>
                                                    <span class="h6 text-primary fw-bold">$<?php echo number_format($item['price'], 2); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="quantity-selector">
                                                <label class="form-label small fw-bold">Quantity:</label>
                                                <input type="number" name="quantities[<?php echo $item['id']; ?>]" 
                                                       value="<?php echo $item['quantity']; ?>" 
                                                       min="1" max="<?php echo $item['stock_quantity']; ?>"
                                                       class="form-control form-control-sm">
                                            </div>
                                        </div>
                                        <div class="col-md-2 text-center">
                                            <h6 class="fw-bold text-primary">$<?php echo number_format($item_total, 2); ?></h6>
                                        </div>
                                        <div class="col-md-1 text-center">
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                                <button type="submit" name="remove_item" class="btn btn-outline-danger btn-sm">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </form>
                        </div>
                        <div class="card-footer bg-white py-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" form="cartForm" name="update_cart" class="btn btn-primary">
                                        <i class="fas fa-sync-alt me-2"></i>Update Cart
                                    </button>
                                </div>
                                <div class="col-md-6 text-end">
                                    <a href="products.php" class="btn btn-outline-primary">
                                        <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 sticky-top" style="top: 100px;">
                        <div class="card-header bg-primary text-white py-3">
                            <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>PKR<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <span class="<?php echo $shipping == 0 ? 'text-success' : ''; ?>">
                                    <?php echo $shipping == 0 ? 'FREE' : '$' . number_format($shipping, 2); ?>
                                </span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tax (1%):</span>
                                <span>PKR<?php echo number_format($tax, 2); ?></span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total:</strong>
                                <strong class="h5 text-primary">$<?php echo number_format($total, 2); ?></strong>
                            </div>
                            
                            <?php if ($subtotal < 100): ?>
                                <div class="alert alert-info small">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Add PKR<?php echo number_format(100 - $subtotal, 2); ?> more for free shipping!
                                </div>
                            <?php else: ?>
                                <div class="alert alert-success small">
                                    <i class="fas fa-check-circle me-2"></i>
                                    You qualify for free shipping!
                                </div>
                            <?php endif; ?>
                            
                            <a href="checkout.php" class="btn btn-success w-100 py-3 fw-bold">
                                <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                            </a>
                            
                            <div class="text-center mt-3">
                                <small class="text-muted">
                                    <i class="fas fa-lock me-1"></i>Secure checkout guaranteed
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.cart-item:hover {
    background-color: #f8f9fa;
}

.quantity-selector input {
    max-width: 80px;
}

.sticky-top {
    position: sticky;
    z-index: 100;
}
</style>

<?php include 'footer.php'; ?>