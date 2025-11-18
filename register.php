<?php
include 'config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('index.php');
}

// Handle registration
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = sanitize($_POST['phone']);
    
    $errors = [];
    
    // Validation
    if (empty($name)) $errors[] = "Name is required";
    if (empty($email)) $errors[] = "Email is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if (empty($password)) $errors[] = "Password is required";
    if ($password != $confirm_password) $errors[] = "Passwords do not match";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters";
    
    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        $errors[] = "Email already exists";
    }
    
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, phone) VALUES (?, ?, ?, ?)");
        
        if ($stmt->execute([$name, $email, $hashed_password, $phone])) {
            $success = "Registration successful! You can now login.";
        } else {
            $errors[] = "Registration failed. Please try again.";
        }
    }
}

$page_title = "Register - " . SITE_NAME;
include 'header.php';
?>

<!-- Hero Section -->
<section class="hero-section" style="background: linear-gradient(135deg, #fd7e14 0%, #e4a11b 100%); padding: 80px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Join Our Community!</h1>
                <p class="lead mb-4">Create an account to enjoy exclusive benefits, track your orders, and become part of our cycling family.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="login.php" class="btn btn-light btn-lg">
                        <i class="fas fa-sign-in-alt me-2"></i>Existing User?
                    </a>
                    <a href="products.php" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-bicycle me-2"></i>Browse Products
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-user-plus fa-10x text-light opacity-75"></i>
            </div>
        </div>
    </div>
</section>

<!-- Registration Form -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-success text-white text-center py-4">
                        <h3 class="mb-0"><i class="fas fa-user-plus me-2"></i>Create New Account</h3>
                    </div>
                    <div class="card-body p-5">
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success text-center">
                                <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                                <br><a href="login.php" class="btn btn-primary btn-sm mt-2">Login Now</a>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Full Name *</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-user text-muted"></i>
                                        </span>
                                        <input type="text" name="name" class="form-control border-start-0" required 
                                               value="<?php echo $_POST['name'] ?? ''; ?>" 
                                               placeholder="Enter your full name">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Email Address *</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-envelope text-muted"></i>
                                        </span>
                                        <input type="email" name="email" class="form-control border-start-0" required 
                                               value="<?php echo $_POST['email'] ?? ''; ?>" 
                                               placeholder="Enter your email">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Phone Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-phone text-muted"></i>
                                        </span>
                                        <input type="text" name="phone" class="form-control border-start-0" 
                                               value="<?php echo $_POST['phone'] ?? ''; ?>" 
                                               placeholder="Enter your phone">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">City</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-city text-muted"></i>
                                        </span>
                                        <input type="text" name="city" class="form-control border-start-0" 
                                               value="<?php echo $_POST['city'] ?? ''; ?>" 
                                               placeholder="Enter your city">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Password *</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-lock text-muted"></i>
                                        </span>
                                        <input type="password" name="password" class="form-control border-start-0" required 
                                               placeholder="Create password (min 6 characters)">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Confirm Password *</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-lock text-muted"></i>
                                        </span>
                                        <input type="password" name="confirm_password" class="form-control border-start-0" required 
                                               placeholder="Confirm your password">
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" required id="terms">
                                        <label class="form-check-label" for="terms">
                                            I agree to the <a href="#" class="text-decoration-none">Terms & Conditions</a> and <a href="#" class="text-decoration-none">Privacy Policy</a>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-success btn-lg px-5 py-3">
                                        <i class="fas fa-user-plus me-2"></i>Create Account
                                    </button>
                                </div>
                                
                                <div class="col-12 text-center">
                                    <p class="mb-0 mt-3">Already have an account? 
                                        <a href="login.php" class="text-decoration-none fw-bold">Login here</a>
                                    </p>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Benefits Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="display-5 fw-bold text-center mb-5">Benefits of Creating an Account</h2>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <i class="fas fa-shopping-bag fa-2x text-primary mb-3"></i>
                <h5>Easy Ordering</h5>
                <p class="text-muted">Quick and secure checkout process</p>
            </div>
            <div class="col-md-3">
                <i class="fas fa-box-open fa-2x text-success mb-3"></i>
                <h5>Order Tracking</h5>
                <p class="text-muted">Track your orders in real-time</p>
            </div>
            <div class="col-md-3">
                <i class="fas fa-tags fa-2x text-warning mb-3"></i>
                <h5>Exclusive Deals</h5>
                <p class="text-muted">Get special offers and discounts</p>
            </div>
            <div class="col-md-3">
                <i class="fas fa-history fa-2x text-info