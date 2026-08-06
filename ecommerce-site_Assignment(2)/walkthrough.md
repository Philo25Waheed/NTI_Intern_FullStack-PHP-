# Walkthrough - E-Commerce Website (NTI Assignment)

We have built a fully functional, modern, responsive 3-page e-commerce web application using **PHP, HTML5, CSS3, and Bootstrap 5** according to the assignment requirements.

---

## 📸 Visual Showcase & Page Features

### 1. Home Page (`index.php`)
- **Navbar**: Brand name `NovaStore` on the left, 3 right-aligned navigation links (`Home`, `All Products`, `Account`) plus `Logout`.
- **Hero Header**: High-resolution background image featuring an overlay banner with `"Welcome to our store"` and action buttons.
- **Store Features**: Cards highlighting Free Shipping, Secure Payments, and 24/7 Support.

![Home Page Screenshot](file:///C:/Users/Philo%20Waheed/.gemini/antigravity-ide/brain/caa41281-ac7e-4e86-b235-a710c0df190d/index_page_1786006315335.png)

---

### 2. All Products Page (`products.php`)
- PHP Associative array `$products` containing 6 products.
- `foreach ($products as $product => $values)` loop rendering responsive Bootstrap cards with images, descriptions, badges, prices, and Add to Cart buttons.

```php
$products = [
    'Wireless Headphones' => [
        'price' => '620 EGP',
        'img'   => 'assets/images/1.png',
        'desc'  => 'High-definition noise-canceling wireless headphones...'
    ],
    'Smart Watch Pro' => [
        'price' => '6500 EGP',
        'img'   => 'assets/images/2.png',
        'desc'  => 'Next-gen smartwatch featuring active heart monitoring...'
    ],
    // ... up to 6 products
];
```

![All Products Catalog Screenshot](file:///C:/Users/Philo%20Waheed/.gemini/antigravity-ide/brain/caa41281-ac7e-4e86-b235-a710c0df190d/products_top_1786006330252.png)

---

### 3. Account Page (`account.php`) & PHP Session State Management

#### **State 1: Unregistered / Not Logged In User**
- Presents a login/register form requesting **Email** and **Password**.
- Includes complete server-side PHP input validation. If any errors occur, clear feedback alerts are shown.
- Upon valid submission, stores login state and email in `$_SESSION` and redirects to `products.php`.

![State 1 Form Screenshot](file:///C:/Users/Philo%20Waheed/.gemini/antigravity-ide/brain/caa41281-ac7e-4e86-b235-a710c0df190d/state1_login_1786006324990.png)
![State 1 Validation Errors](file:///C:/Users/Philo%20Waheed/.gemini/antigravity-ide/brain/caa41281-ac7e-4e86-b235-a710c0df190d/state1_errors_1786006361657.png)

#### **State 2: Logged In User Profile Update**
- When a logged-in user clicks `Account`, a form with **7 fields** is loaded:
  1. `username`
  2. `email` (prefilled from session)
  3. `password`
  4. `phone-number`
  5. `facebook account url`
  6. `twitter account url`
  7. `instagram account url`
- PHP server-side validation is executed on all 7 fields.
- Upon valid submission, profile details are saved to `$_SESSION['profile']` and user is redirected to `index.php`.

![State 2 Profile Form Screenshot](file:///C:/Users/Philo%20Waheed/.gemini/antigravity-ide/brain/caa41281-ac7e-4e86-b235-a710c0df190d/state2_profile_1786006430404.png)
![State 2 Validation Errors](file:///C:/Users/Philo%20Waheed/.gemini/antigravity-ide/brain/caa41281-ac7e-4e86-b235-a710c0df190d/state2_errors_1786006489422.png)

---

### 4. Logout Script (`logout.php`)
- Destroys active PHP session using `session_destroy()`.
- Redirects to `index.php`.
- Navigating back to `account.php` presents State 1 (Login form) again.

---

## 🛠️ Verification & Testing Summary

| Test Case | Method | Result |
| :--- | :--- | :--- |
| PHP Syntax Linting | `php -l` on all `.php` files | ✅ 0 Errors |
| Navbar Links & Layout | Browser Navigation | ✅ Passed |
| Products Associative Array Loop | `foreach` rendering 6 Bootstrap cards | ✅ Passed |
| State 1 Validation | Submitting invalid email & short password | ✅ Errors displayed correctly |
| State 1 Success Flow | Valid login form submit | ✅ Redirected to `products.php` |
| State 2 Validation | Submitting invalid phone & social URLs | ✅ All 7 field errors displayed |
| State 2 Success Flow | Valid profile form submit | ✅ Profile saved & redirected to `index.php` |
| Logout Execution | Click Logout button | ✅ Session destroyed, State 1 restored |
