<?php
include 'config.php';
$page_title = "Contact Us - " . SITE_NAME;
include 'header.php';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    
    // Here you can save to database or send email
    $success = "Thank you for your message! We'll get back to you within 24 hours.";
}
?>

<!-- Hero Section -->
<section class="hero-section" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">Get In Touch</h1>
                <p class="lead mb-4">Have questions about our products? Need assistance with your purchase? We're here to help! Reach out to our friendly team.</p>
                <a href="#contact-form" class="btn btn-light btn-lg me-3">
                    <i class="fas fa-envelope me-2"></i>Send Message
                </a>
                <a href="tel:+923001234567" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-phone me-2"></i>Call Now
                </a>
            </div>
            <div class="col-lg-4 text-center">
                <i class="fas fa-headset fa-10x text-light opacity-75"></i>
            </div>
        </div>
    </div>
</section>

<!-- Contact Information -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body py-4">
                        <i class="fas fa-map-marker-alt fa-3x text-primary mb-3"></i>
                        <h4>Visit Our Store</h4>
                        <p class="text-muted">Islamabad Pakistan</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-directions me-1"></i>Get Directions
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body py-4">
                        <i class="fas fa-phone fa-3x text-success mb-3"></i>
                        <h4>Call Us</h4>
                        <p class="text-muted">+92 3445341740<br>+92 3201579170</p>
                        <p class="small text-muted">Mon-Sun: 9:00 AM - 10:00 PM</p>
                        <a href="tel:+923001234567" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-phone me-1"></i>Call Now
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body py-4">
                        <i class="fas fa-envelope fa-3x text-warning mb-3"></i>
                        <h4>Email Us</h4>
                        <p class="text-muted">ilyasqureeshi789@gmail.com<br>@ilyascycles.com<br>support@ilyascycles.com</p>
                        <p class="small text-muted">We respond within 24 hours</p>
                        <a href="mailto:info@ilyascycles.com" class="btn btn-outline-warning btn-sm">
                            <i class="fas fa-envelope me-1"></i>Send Email
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form -->
<section id="contact-form" class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card border-0 shadow">
                    <div class="card-header bg-primary text-white text-center py-4">
                        <h3 class="mb-0"><i class="fas fa-paper-plane me-2"></i>Send Us a Message</h3>
                    </div>
                    <div class="card-body p-5">
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success text-center">
                                <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Your Name *</label>
                                    <input type="text" name="name" class="form-control" required placeholder="Enter your full name">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Email Address *</label>
                                    <input type="email" name="email" class="form-control" required placeholder="Enter your email">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">Subject *</label>
                                    <input type="text" name="subject" class="form-control" required placeholder="What is this regarding?">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">Message *</label>
                                    <textarea name="message" class="form-control" rows="5" required placeholder="Tell us how we can help you..."></textarea>
                                </div>
                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-primary btn-lg px-5">
                                        <i class="fas fa-paper-plane me-2"></i>Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Store Hours -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-4">Store Hours</h2>
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="py-2 border-bottom"><strong>Monday - Friday:</strong> 9:00 AM - 8:00 PM</li>
                            <li class="py-2 border-bottom"><strong>Saturday:</strong> 10:00 AM - 6:00 PM</li>
                            <li class="py-2 border-bottom"><strong>Sunday:</strong> 11:00 AM - 5:00 PM</li>
                            <li class="py-2 text-success"><strong>24/7 Online Support Available</strong></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>