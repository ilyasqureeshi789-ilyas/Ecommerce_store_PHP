<?php
include 'config.php';
$page_title = "About Us - " . SITE_NAME;
include 'header.php';

// Get company stats from database
$total_products = $pdo->query("SELECT COUNT(*) FROM products WHERE status='active'")->fetchColumn();
$total_categories = $pdo->query("SELECT COUNT(*) FROM categories WHERE status='active'")->fetchColumn();
$total_customers = $pdo->query("SELECT COUNT(*) FROM users WHERE user_type='customer'")->fetchColumn();
?>

<!-- Hero Section -->
<section class="hero-section" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">About Ilyas Branded Cycle Store</h1>
                <p class="lead mb-4">Your trusted partner for premium quality bicycles since 2010. We are passionate about cycling and committed to providing the best products and services to our customers.</p>
                <a href="products.php" class="btn btn-light btn-lg me-3">
                    <i class="fas fa-bicycle me-2"></i>Shop Now
                </a>
                <a href="contact.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-phone me-2"></i>Contact Us
                </a>
            </div>
            <div class="col-lg-4 text-center">
                <img src="https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?w=400&auto=format&fit=crop&q=60" 
                     alt="About Us" class="img-fluid rounded-circle shadow">
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3">
                <div class="card border-0 bg-white shadow-sm">
                    <div class="card-body py-4">
                        <i class="fas fa-bicycle fa-3x text-primary mb-3"></i>
                        <h2 class="fw-bold text-primary"><?php echo $total_products; ?>+</h2>
                        <p class="mb-0 fw-bold">Products</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 bg-white shadow-sm">
                    <div class="card-body py-4">
                        <i class="fas fa-tags fa-3x text-success mb-3"></i>
                        <h2 class="fw-bold text-success"><?php echo $total_categories; ?></h2>
                        <p class="mb-0 fw-bold">Categories</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 bg-white shadow-sm">
                    <div class="card-body py-4">
                        <i class="fas fa-users fa-3x text-warning mb-3"></i>
                        <h2 class="fw-bold text-warning"><?php echo $total_customers; ?>+</h2>
                        <p class="mb-0 fw-bold">Happy Customers</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 bg-white shadow-sm">
                    <div class="card-body py-4">
                        <i class="fas fa-calendar-alt fa-3x text-info mb-3"></i>
                        <h2 class="fw-bold text-info">10+</h2>
                        <p class="mb-0 fw-bold">Years Experience</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Story -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1571068316344-75bc76f77890?w=500&auto=format&fit=crop&q=60" 
                     alt="Our Story" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-6">
                <h2 class="display-5 fw-bold mb-4">Our Story</h2>
                <p class="lead">Founded in 2020, Ilyas Branded Cycle Store started as a small family business with a passion for cycling. Today, we've grown into one of the most trusted bicycle retailers in the region.</p>
                <p>We believe that cycling is not just a mode of transportation, but a lifestyle that promotes health, sustainability, and adventure. Our mission is to make quality cycling accessible to everyone.</p>
                <div class="mt-4">
                    <a href="contact.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-handshake me-2"></i>Join Our Community
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="display-5 fw-bold text-center mb-5">Why Choose Us?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 h-100 text-center">
                    <div class="card-body">
                        <i class="fas fa-award fa-3x text-warning mb-3"></i>
                        <h4>Quality Guarantee</h4>
                        <p>All our bicycles come with warranty and quality assurance from top brands.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 h-100 text-center">
                    <div class="card-body">
                        <i class="fas fa-tools fa-3x text-primary mb-3"></i>
                        <h4>Expert Service</h4>
                        <p>Free assembly and professional maintenance services from our expert technicians.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 h-100 text-center">
                    <div class="card-body">
                        <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                        <h4>Secure Shopping</h4>
                        <p>Safe and secure payment methods with buyer protection guarantee.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 text-white" style="background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);">
    <div class="container text-center">
        <h2 class="display-5 fw-bold mb-4">Ready to Start Your Cycling Journey?</h2>
        <p class="lead mb-4">Join thousands of satisfied customers who trust Ilyas Branded Cycle Store for their cycling needs.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="products.php" class="btn btn-light btn-lg">
                <i class="fas fa-bicycle me-2"></i>Explore Products
            </a>
            <a href="contact.php" class="btn btn-outline-light btn-lg">
                <i class="fas fa-phone me-2"></i>Get In Touch
            </a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>