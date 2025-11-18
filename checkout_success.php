<?php
// checkout_success.php
session_start();

// Check if user came from checkout process
if (!isset($_SERVER['HTTP_REFERER']) || strpos($_SERVER['HTTP_REFERER'], 'checkout') === false) {
    header('Location: checkout.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed - Ilyas Branded Cycle Store</title>
    <!-- Include all your existing CSS and JS links from checkout page -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .success-hero {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 100px 0;
        }
        .success-card {
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-top: 5px solid #28a745;
        }
    </style>
</head>
<body>
    <!-- Include your navigation from checkout page -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-bicycle me-2"></i>
                Ilyas Branded Cycle Store
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">
                            <i class="fas fa-bicycle me-1"></i>Products
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Success Hero Section -->
    <section class="success-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-4 text-white">
                        <i class="fas fa-check-circle me-3"></i>Order Confirmed!
                    </h1>
                    <p class="lead mb-4 text-white">Thank you for shopping with Ilyas Branded Cycle Store</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="index.php" class="btn btn-light btn-lg">
                            <i class="fas fa-home me-2"></i>Back to Home
                        </a>
                        <a href="products.php" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-bicycle me-2"></i>Continue Shopping
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <i class="fas fa-check-circle fa-10x text-white opacity-75"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Message Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card success-card">
                        <div class="card-body p-5 text-center">
                            <div class="mb-4">
                                <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                            </div>
                            
                            <h2 class="text-success mb-3">Thank You for Your Order!</h2>
                            
                            <p class="lead mb-3">Your order has been confirmed successfully.</p>
                            
                            <p class="mb-4">You will receive an order confirmation email shortly with all the details.</p>
                            
                            <div class="alert alert-light border mt-4">
                                <p class="mb-0"><strong>We appreciate your business and hope you enjoy your new cycle!</strong></p>
                            </div>

                            <?php if (isset($_GET['order_id'])): ?>
                            <div class="alert alert-info mt-4">
                                <h6>Order Reference</h6>
                                <p class="mb-0">Order #<?php echo htmlspecialchars($_GET['order_id']); ?></p>
                            </div>
                            <?php endif; ?>

                            <div class="mt-5">
                                <h5 class="mb-3">What's Next?</h5>
                                <div class="row text-start">
                                    <div class="col-md-4 mb-3">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-envelope text-primary me-3 fa-lg"></i>
                                            <div>
                                                <small class="fw-bold">Email Confirmation</small>
                                                <br>
                                                <small class="text-muted">Check your inbox</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-shipping-fast text-info me-3 fa-lg"></i>
                                            <div>
                                                <small class="fw-bold">Order Processing</small>
                                                <br>
                                                <small class="text-muted">We'll prepare your order</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-bicycle text-success me-3 fa-lg"></i>
                                            <div>
                                                <small class="fw-bold">Delivery</small>
                                                <br>
                                                <small class="text-muted">Get ready to ride!</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Include your footer -->
    <footer class="bg-dark text-white mt-5">
        <!-- Your existing footer code -->
    </footer>

    <!-- Include your existing JS files -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>