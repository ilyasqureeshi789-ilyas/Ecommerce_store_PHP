<?php
// This must be the VERY FIRST LINE - no spaces before
include 'config.php';

// Check if user is logged in - do this BEFORE any output
if (!isLoggedIn()) {
    $_SESSION['redirect_url'] = 'checkout.php';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Get user details
$user_stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user_stmt->execute([$user_id]);
$user = $user_stmt->fetch();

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

// Check if cart is empty - do this BEFORE any output
if (empty($cart_items)) {
    redirect('cart.php');
}

// Calculate totals
$subtotal = 0;
foreach ($cart_items as $item) {
    $price = $item['sale_price'] ?: $item['price'];
    $subtotal += $price * $item['quantity'];
}
$shipping = $subtotal > 100 ? 0 : 15;
$tax = $subtotal * 0.01; // 8% tax
$total = $subtotal + $shipping + $tax;

// Handle checkout form submission - do this BEFORE any output
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $shipping_address = sanitize($_POST['shipping_address']);
    $city = sanitize($_POST['city']);
    $phone = sanitize($_POST['phone']);
    $payment_method = sanitize($_POST['payment_method']);
    
    // Generate unique order number
    $order_number = 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());
    
    try {
        $pdo->beginTransaction();
        
        // Create order
        $order_stmt = $pdo->prepare("
            INSERT INTO orders (user_id, order_number, total_amount, shipping_address, payment_method, payment_status) 
            VALUES (?, ?, ?, ?, ?, 'pending')
        ");
        $order_stmt->execute([$user_id, $order_number, $total, $shipping_address, $payment_method]);
        $order_id = $pdo->lastInsertId();
        
        // Add order items
        $order_item_stmt = $pdo->prepare("
            INSERT INTO order_items (order_id, product_id, quantity, price) 
            VALUES (?, ?, ?, ?)
        ");
        
        foreach ($cart_items as $item) {
            $price = $item['sale_price'] ?: $item['price'];
            $order_item_stmt->execute([$order_id, $item['product_id'], $item['quantity'], $price]);
            
            // Update product stock
            $update_stmt = $pdo->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");
            $update_stmt->execute([$item['quantity'], $item['product_id']]);
        }
        
        // Clear cart
        $clear_cart_stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $clear_cart_stmt->execute([$user_id]);
        
        $pdo->commit();
        
        // Set session variables for success page
        $_SESSION['order_success'] = true;
        $_SESSION['order_number'] = $order_number;
        
        // Redirect to order success page - this must happen BEFORE any HTML output
        redirect('order-success.php?order_id=' . $order_id);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Order failed: " . $e->getMessage();
    }
}

// NOW we can set the page title and include header
$page_title = "Checkout - " . SITE_NAME;
include 'header.php';
?>

<!-- Hero Section -->
<section class="hero-section" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); padding: 80px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4 text-white">Checkout</h1>
                <p class="lead mb-4 text-white">Complete your purchase with secure checkout</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="cart.php" class="btn btn-light btn-lg">
                        <i class="fas fa-arrow-left me-2"></i>Back to Cart
                    </a>
                    <a href="products.php" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-bicycle me-2"></i>Continue Shopping
                    </a>
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <i class="fas fa-credit-card fa-10x text-white opacity-75"></i>
            </div>
        </div>
    </div>
</section>

<!-- Hero Section 2 -->
<section class="hero-section" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); padding: 80px 0;">
    <!-- ... your existing hero section code ... -->
</section>

<!-- ADD THIS SUCCESS MESSAGE SECTION -->
<div class="container mt-4">
    <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <div class="text-center">
            <h4 class="alert-heading"><i class="fas fa-check-circle me-2"></i>Thank You for Your Order!</h4>
            <p class="mb-1">Your order has been confirmed successfully.</p>
            <p class="mb-0">You will receive an order confirmation email shortly with all the details.</p>
            <hr>
            <p class="mb-0">We appreciate your business and hope you enjoy your new cycle!</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
</div>

<!-- Checkout Form -->
<section class="py-5">
    <!-- ... your existing checkout form ... -->
</section>

<!-- Checkout Form -->
<section class="py-5">
    <div class="container">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form method="POST" action="process_checkout.php" id="checkoutForm">
            <div class="row">
                <!-- Shipping Information -->
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-primary text-white py-3">
                            <h5 class="mb-0"><i class="fas fa-shipping-fast me-2"></i>Shipping Information</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Full Name *</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Email Address *</label>
                                    <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">Shipping Address *</label>
                                    <textarea name="shipping_address" class="form-control" rows="3" required 
                                              placeholder="Enter your complete shipping address"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">City *</label>
                                    <input type="text" name="city" class="form-control" required 
                                           value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>" 
                                           placeholder="Enter your city">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Phone Number *</label>
                                    <input type="text" name="phone" class="form-control" required 
                                           value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" 
                                           placeholder="Enter your phone number">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-primary text-white py-3">
                            <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Payment Method</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="payment-methods">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="payment_method" 
                                           id="cash_on_delivery" value="cash_on_delivery" checked>
                                    <label class="form-check-label fw-bold" for="cash_on_delivery">
                                        <i class="fas fa-money-bill-wave me-2 text-success"></i>Cash on Delivery
                                    </label>
                                    <p class="text-muted small mb-0 ms-4">Pay when you receive your order</p>
                                </div>
                                
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="payment_method" 
                                           id="credit_card" value="credit_card">
                                    <label class="form-check-label fw-bold" for="credit_card">
                                        <i class="fas fa-credit-card me-2 text-primary"></i>Credit/Debit Card
                                    </label>
                                    <p class="text-muted small mb-0 ms-4">Secure payment with your card</p>
                                </div>
                                
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" 
                                           id="bank_transfer" value="bank_transfer">
                                    <label class="form-check-label fw-bold" for="bank_transfer">
                                        <i class="fas fa-university me-2 text-info"></i>Bank Transfer
                                    </label>
                                    <p class="text-muted small mb-0 ms-4">Transfer money directly to our bank account</p>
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
                            <!-- Order Items -->
                            <div class="order-items mb-4">
                                <h6 class="fw-bold mb-3">Order Items (<?php echo count($cart_items); ?>)</h6>
                                <?php foreach ($cart_items as $item): 
                                    $price = $item['sale_price'] ?: $item['price'];
                                ?>
                                <div class="order-item d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                    <div>
                                        <small class="fw-bold"><?php echo $item['name']; ?></small>
                                        <br>
                                        <small class="text-muted">Qty: <?php echo $item['quantity']; ?> × PKR<?php echo number_format($price, 2); ?></small>
                                    </div>
                                    <small class="fw-bold">$<?php echo number_format($price * $item['quantity'], 2); ?></small>
                                </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- Price Breakdown -->
                            <div class="price-breakdown">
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
                                <div class="d-flex justify-content-between mb-4">
                                    <strong class="h5">Total:</strong>
                                    <strong class="h5 text-primary">PKR<?php echo number_format($total, 2); ?></strong>
                                </div>
                            </div>

                            <!-- Terms and Place Order -->
                            <div class="terms-section">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="agree_terms" required>
                                    <label class="form-check-label small" for="agree_terms">
                                        I agree to the <a href="#" class="text-decoration-none">Terms & Conditions</a> and <a href="#" class="text-decoration-none">Privacy Policy</a>
                                    </label>
                                </div>
                                
                                <button type="submit" name="place_order" class="btn btn-success w-100 py-3 fw-bold">
                                    <i class="fas fa-lock me-2"></i>Place Order
                                </button>
                                
                                <div class="text-center mt-3">
                                    <small class="text-muted">
                                        <i class="fas fa-shield-alt me-1"></i>Your payment information is secure
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<style>
.sticky-top {
    position: sticky;
    z-index: 100;
}

.order-item {
    font-size: 0.9rem;
}

.payment-methods .form-check-label {
    font-size: 1.1rem;
}
</style>

<script>
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    const agreeTerms = document.getElementById('agree_terms');
    if (!agreeTerms.checked) {
        e.preventDefault();
        alert('Please agree to the Terms & Conditions to place your order.');
        agreeTerms.focus();
    }
});
</script>

<?php include 'footer.php'; ?>