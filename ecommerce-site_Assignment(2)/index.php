<?php
$pageTitle = "Home";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main>
    <?php if (isset($_SESSION['flash_message'])): ?>
        <div class="container my-3">
            <div class="alert alert-success alert-custom d-flex align-items-center shadow-sm mb-0" role="alert">
                <i class="fa-solid fa-circle-check fs-4 me-3 text-success"></i>
                <div>
                    <?php 
                        echo $_SESSION['flash_message']; 
                        unset($_SESSION['flash_message']);
                    ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Hero Header with Background Image -->
    <header class="hero-header">
        <div class="hero-content">
            <span class="badge bg-light text-primary px-3 py-2 rounded-pill fw-semibold mb-3 text-uppercase tracking-wider">
                <i class="fa-solid fa-sparkles me-1"></i> New Season Arrivals
            </span>
            <h1>Welcome to our store</h1>
            <p>Discover cut-edge electronics, premium gadgets, and exclusive deals tailored just for you.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="products.php" class="btn btn-gradient">
                    <i class="fa-solid fa-bag-shopping me-2"></i> Explore Products
                </a>
                <a href="account.php" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold">
                    <i class="fa-solid fa-user me-2"></i> My Account
                </a>
            </div>
        </div>
    </header>

    <!-- Store Features Showcase -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fa-solid fa-truck-fast"></i>
                        </div>
                        <h4 class="fw-bold fs-5 mb-2">Free Fast Shipping</h4>
                        <p class="text-muted mb-0">Get your orders delivered to your doorstep swiftly with tracking.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h4 class="fw-bold fs-5 mb-2">Secure Payments</h4>
                        <p class="text-muted mb-0">100% safe transaction processing and encrypted customer data.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <h4 class="fw-bold fs-5 mb-2">24/7 Support</h4>
                        <p class="text-muted mb-0">Our dedicated support team is here to assist you anytime.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


</main>

<?php include 'includes/footer.php'; ?>
