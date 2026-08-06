<?php
$pageTitle = "All Products";
include 'includes/header.php';
include 'includes/navbar.php';

// Associative Array containing 6 products
$products = [
    'Wireless Headphones' => [
        'price' => '620 EGP',
        'img'   => 'assets/images/1.png',
        'desc'  => 'High-definition noise-canceling wireless headphones with immersive bass & 30-hour battery life.'
    ],
    'Smart Watch Pro' => [
        'price' => '6500 EGP',
        'img'   => 'assets/images/2.png',
        'desc'  => 'Next-gen smartwatch featuring active heart monitoring, built-in GPS, and crystal-clear AMOLED display.'
    ],
    'Gaming Laptop' => [
        'price' => '24500 EGP',
        'img'   => 'assets/images/3.png',
        'desc'  => 'Ultra-thin gaming powerhouse equipped with latest RTX graphics card, 16GB RAM, and 144Hz screen.'
    ],
    'Mechanical Keyboard' => [
        'price' => '1200 EGP',
        'img'   => 'assets/images/4.png',
        'desc'  => 'Full RGB backlit mechanical keyboard with tactile blue switches and custom macro programmable keys.'
    ],
    'Wireless Ergonomic Mouse' => [
        'price' => '850 EGP',
        'img'   => 'assets/images/5.png',
        'desc'  => 'Precision optical wireless mouse featuring ergonomic grip, adjustable DPI, and silent click tech.'
    ],
    'Ultra HD 4K Monitor' => [
        'price' => '8900 EGP',
        'img'   => 'assets/images/6.png',
        'desc'  => '27-inch 4K IPS bezel-less display monitor delivering stunning color accuracy and HDR brightness.'
    ]
];
?>

<main class="py-5">
    <div class="container">
        <!-- Page Header -->
        <div class="text-center mb-5">
            <span class="text-primary fw-bold text-uppercase tracking-wider small">Our Catalog</span>
            <h2 class="display-5 fw-bold text-dark">All Products</h2>
            <p class="text-muted mx-auto" style="max-width: 550px;">
                Browse our premium selection of top-rated tech gadgets and electronic accessories.
            </p>
        </div>

        <?php if (isset($_SESSION['flash_message'])): ?>
            <div class="alert alert-success alert-custom d-flex align-items-center shadow-sm mb-4" role="alert">
                <i class="fa-solid fa-circle-check fs-4 me-3 text-success"></i>
                <div>
                    <?php 
                        echo $_SESSION['flash_message']; 
                        unset($_SESSION['flash_message']);
                    ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Products Grid (6 Products loop) -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($products as $product => $values): ?>
                <div class="col">
                    <div class="card product-card">
                        <div class="product-img-wrapper">
                            <img src="<?php echo htmlspecialchars($values['img']); ?>" alt="<?php echo htmlspecialchars($product); ?>" class="card-img-top">
                            <span class="badge-tag">Featured</span>
                        </div>
                        <div class="card-body">
                            <h5 class="product-title"><?php echo htmlspecialchars($product); ?></h5>
                            <p class="product-desc"><?php echo htmlspecialchars($values['desc']); ?></p>
                            
                            <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-auto">
                                <div class="product-price">
                                    <?php echo htmlspecialchars($values['price']); ?>
                                </div>
                                <button class="btn btn-add-cart btn-sm px-3">
                                    <i class="fa-solid fa-cart-shopping me-1"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
