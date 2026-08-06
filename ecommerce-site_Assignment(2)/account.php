<?php
$pageTitle = "Account";
include 'includes/header.php';
include 'includes/navbar.php';

// Determine if user is logged in
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;

// Initialize error and old value arrays
$errors = [];
$old = [];

// Handle State 1 Form Submission (Login / Simple Account Creation)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $old['email'] = $email;

    // Validation
    if (empty($email)) {
        $errors['email'] = "Email address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Please enter a valid email address (e.g. user@example.com).";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters long.";
    }

    // If no validation errors, store in session and redirect to all products page
    if (empty($errors)) {
        $_SESSION['logged_in'] = true;
        $_SESSION['user_email'] = $email;
        $_SESSION['flash_message'] = "Login successful! Welcome to our store.";
        header("Location: products.php");
        exit();
    }
}

// Handle State 2 Form Submission (Complete User Profile Expansion)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    $username      = trim($_POST['username'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $password      = $_POST['password'] ?? '';
    $phone         = trim($_POST['phone'] ?? '');
    $facebook_url  = trim($_POST['facebook_url'] ?? '');
    $twitter_url   = trim($_POST['twitter_url'] ?? '');
    $instagram_url = trim($_POST['instagram_url'] ?? '');

    // Store old values for form re-population
    $old = [
        'username'      => $username,
        'email'         => $email,
        'phone'         => $phone,
        'facebook_url'  => $facebook_url,
        'twitter_url'   => $twitter_url,
        'instagram_url' => $instagram_url,
    ];

    // 1. Username Validation
    if (empty($username)) {
        $errors['username'] = "Username is required.";
    } elseif (strlen($username) < 3) {
        $errors['username'] = "Username must be at least 3 characters long.";
    }

    // 2. Email Validation
    if (empty($email)) {
        $errors['email'] = "Email address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Please enter a valid email address.";
    }

    // 3. Password Validation
    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters long.";
    }

    // 4. Phone Number Validation
    if (empty($phone)) {
        $errors['phone'] = "Phone number is required.";
    } elseif (!preg_match('/^[0-9+\s\-]{8,15}$/', $phone)) {
        $errors['phone'] = "Please enter a valid phone number (e.g., 01012345678 or +201012345678).";
    }

    // Helper function for URL validation
    function validate_url($url, $domain_keyword = '') {
        if (empty($url)) return false;
        if (!filter_var($url, FILTER_VALIDATE_URL)) return false;
        if (!empty($domain_keyword) && strpos(strtolower($url), $domain_keyword) === false) return false;
        return true;
    }

    // 5. Facebook URL Validation
    if (empty($facebook_url)) {
        $errors['facebook_url'] = "Facebook profile URL is required.";
    } elseif (!validate_url($facebook_url, 'facebook.com')) {
        $errors['facebook_url'] = "Please enter a valid Facebook URL (e.g. https://facebook.com/yourprofile).";
    }

    // 6. Twitter URL Validation
    if (empty($twitter_url)) {
        $errors['twitter_url'] = "Twitter profile URL is required.";
    } elseif (!validate_url($twitter_url, 'twitter.com') && !validate_url($twitter_url, 'x.com')) {
        $errors['twitter_url'] = "Please enter a valid Twitter/X URL (e.g. https://twitter.com/yourhandle).";
    }

    // 7. Instagram URL Validation
    if (empty($instagram_url)) {
        $errors['instagram_url'] = "Instagram profile URL is required.";
    } elseif (!validate_url($instagram_url, 'instagram.com')) {
        $errors['instagram_url'] = "Please enter a valid Instagram URL (e.g. https://instagram.com/yourhandle).";
    }

    // If all 7 inputs pass validation, store in session and redirect to Home page
    if (empty($errors)) {
        $_SESSION['user_email'] = $email;
        $_SESSION['profile'] = [
            'username'      => $username,
            'email'         => $email,
            'phone'         => $phone,
            'facebook_url'  => $facebook_url,
            'twitter_url'   => $twitter_url,
            'instagram_url' => $instagram_url
        ];
        $_SESSION['flash_message'] = "Profile details successfully updated! Redirected to home page.";
        header("Location: index.php");
        exit();
    }
}
?>

<main class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">

                <?php if (!$isLoggedIn): ?>
                    <!-- ========================================== -->
                    <!-- STATE 1: Unregistered / Not Logged In Form -->
                    <!-- ========================================== -->
                    <div class="account-card mx-auto" style="max-width: 500px;">
                        <div class="form-header">
                            <div class="icon-badge">
                                <i class="fa-solid fa-lock"></i>
                            </div>
                            <h3 class="fw-bold text-dark mb-1">User Login / Register</h3>
                            <p class="text-muted small">Enter your email and password to log in and access products.</p>
                        </div>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger alert-custom mb-4" role="alert">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i>
                                    <strong>Validation Error! Please correct the following:</strong>
                                </div>
                                <ul class="mb-0 ps-4 small">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="account.php" method="POST" novalidate>
                            <input type="hidden" name="action" value="login">

                            <!-- 1. Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                                    <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" id="email" name="email" placeholder="name@example.com" value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>">
                                </div>
                                <?php if (isset($errors['email'])): ?>
                                    <div class="text-danger small mt-1"><?php echo $errors['email']; ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- 2. Password -->
                            <div class="mb-4">
                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                                    <input type="password" class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>" id="password" name="password" placeholder="••••••••">
                                </div>
                                <?php if (isset($errors['password'])): ?>
                                    <div class="text-danger small mt-1"><?php echo $errors['password']; ?></div>
                                <?php endif; ?>
                            </div>

                            <button type="submit" class="btn btn-gradient w-100 py-3 mb-3">
                                <i class="fa-solid fa-right-to-bracket me-2"></i> Submit & View Products
                            </button>
                        </form>
                    </div>

                <?php else: ?>
                    <!-- ========================================== -->
                    <!-- STATE 2: Logged In - Add Profile Info Form -->
                    <!-- ========================================== -->
                    <div class="account-card">
                        <div class="form-header">
                            <div class="icon-badge">
                                <i class="fa-solid fa-user-gear"></i>
                            </div>
                            <h3 class="fw-bold text-dark mb-1">Update Account Profile</h3>
                            <p class="text-muted small">You are logged in as <strong><?php echo htmlspecialchars($_SESSION['user_email']); ?></strong>. Complete your profile details below.</p>
                        </div>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger alert-custom mb-4" role="alert">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fa-solid fa-triangle-exclamation me-2 fs-5"></i>
                                    <strong>Please fix the errors in your submission:</strong>
                                </div>
                                <ul class="mb-0 ps-4 small">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="account.php" method="POST" novalidate>
                            <input type="hidden" name="action" value="update_profile">

                            <div class="row g-3">
                                <!-- 1. Username -->
                                <div class="col-md-6">
                                    <label for="username" class="form-label">1. Username <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                        <input type="text" class="form-control <?php echo isset($errors['username']) ? 'is-invalid' : ''; ?>" id="username" name="username" placeholder="e.g. JohnDoe" value="<?php echo htmlspecialchars($old['username'] ?? $_SESSION['profile']['username'] ?? ''); ?>">
                                    </div>
                                    <?php if (isset($errors['username'])): ?>
                                        <div class="text-danger small mt-1"><?php echo $errors['username']; ?></div>
                                    <?php endif; ?>
                                </div>

                                <!-- 2. Email -->
                                <div class="col-md-6">
                                    <label for="email" class="form-label">2. Email Address <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                                        <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" id="email" name="email" placeholder="name@example.com" value="<?php echo htmlspecialchars($old['email'] ?? $_SESSION['profile']['email'] ?? $_SESSION['user_email'] ?? ''); ?>">
                                    </div>
                                    <?php if (isset($errors['email'])): ?>
                                        <div class="text-danger small mt-1"><?php echo $errors['email']; ?></div>
                                    <?php endif; ?>
                                </div>

                                <!-- 3. Password -->
                                <div class="col-md-6">
                                    <label for="password" class="form-label">3. Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                        <input type="password" class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>" id="password" name="password" placeholder="••••••••">
                                    </div>
                                    <?php if (isset($errors['password'])): ?>
                                        <div class="text-danger small mt-1"><?php echo $errors['password']; ?></div>
                                    <?php endif; ?>
                                </div>

                                <!-- 4. Phone Number -->
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">4. Phone Number <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                                        <input type="text" class="form-control <?php echo isset($errors['phone']) ? 'is-invalid' : ''; ?>" id="phone" name="phone" placeholder="01012345678" value="<?php echo htmlspecialchars($old['phone'] ?? $_SESSION['profile']['phone'] ?? ''); ?>">
                                    </div>
                                    <?php if (isset($errors['phone'])): ?>
                                        <div class="text-danger small mt-1"><?php echo $errors['phone']; ?></div>
                                    <?php endif; ?>
                                </div>

                                <!-- 5. Facebook URL -->
                                <div class="col-12">
                                    <label for="facebook_url" class="form-label">5. Facebook Account URL <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-brands fa-facebook text-primary"></i></span>
                                        <input type="url" class="form-control <?php echo isset($errors['facebook_url']) ? 'is-invalid' : ''; ?>" id="facebook_url" name="facebook_url" placeholder="https://facebook.com/yourusername" value="<?php echo htmlspecialchars($old['facebook_url'] ?? $_SESSION['profile']['facebook_url'] ?? ''); ?>">
                                    </div>
                                    <?php if (isset($errors['facebook_url'])): ?>
                                        <div class="text-danger small mt-1"><?php echo $errors['facebook_url']; ?></div>
                                    <?php endif; ?>
                                </div>

                                <!-- 6. Twitter URL -->
                                <div class="col-12">
                                    <label for="twitter_url" class="form-label">6. Twitter / X Account URL <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-brands fa-twitter text-info"></i></span>
                                        <input type="url" class="form-control <?php echo isset($errors['twitter_url']) ? 'is-invalid' : ''; ?>" id="twitter_url" name="twitter_url" placeholder="https://twitter.com/yourhandle" value="<?php echo htmlspecialchars($old['twitter_url'] ?? $_SESSION['profile']['twitter_url'] ?? ''); ?>">
                                    </div>
                                    <?php if (isset($errors['twitter_url'])): ?>
                                        <div class="text-danger small mt-1"><?php echo $errors['twitter_url']; ?></div>
                                    <?php endif; ?>
                                </div>

                                <!-- 7. Instagram URL -->
                                <div class="col-12">
                                    <label for="instagram_url" class="form-label">7. Instagram Account URL <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-brands fa-instagram text-danger"></i></span>
                                        <input type="url" class="form-control <?php echo isset($errors['instagram_url']) ? 'is-invalid' : ''; ?>" id="instagram_url" name="instagram_url" placeholder="https://instagram.com/yourusername" value="<?php echo htmlspecialchars($old['instagram_url'] ?? $_SESSION['profile']['instagram_url'] ?? ''); ?>">
                                    </div>
                                    <?php if (isset($errors['instagram_url'])): ?>
                                        <div class="text-danger small mt-1"><?php echo $errors['instagram_url']; ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                                <a href="logout.php" class="btn btn-outline-danger rounded-pill px-4" onclick="return confirm('Log out of account?');">
                                    <i class="fa-solid fa-power-off me-1"></i> Logout
                                </a>
                                <button type="submit" class="btn btn-gradient px-5 py-2">
                                    <i class="fa-solid fa-floppy-disk me-2"></i> Save Profile & Go Home
                                </button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
