<?php
session_start();
require_once 'includes/auth.php';
require_once 'includes/products.php';

$auth = new Auth();
$productManager = new ProductManager();

// Get featured products
$featuredProducts = $productManager->getAllProducts(8);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Shopper - Your Online Shopping Destination</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/index.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-shopping-cart me-2"></i>E-Shopper
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="shop.php">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <?php if ($auth->isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="cart.php">
                                <i class="fas fa-shopping-cart"></i> Cart
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <span class="badge bg-danger cart-count">0</span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo $_SESSION['user_name']; ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="dashboard.php">Dashboard</a></li>
                                <li><a class="dropdown-item" href="orders.php">My Orders</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                        <?php if ($auth->isAdmin()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="admin.php">Admin Panel</a>
                            </li>
                        <?php endif; ?>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-75">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold text-white mb-4">
                        Welcome to E-Shopper
                    </h1>
                    <p class="lead text-white mb-4">
                        Discover amazing products at unbeatable prices. Shop the latest trends and enjoy fast delivery.
                    </p>
                    <a href="shop.php" class="btn btn-primary btn-lg">Shop Now</a>
                </div>
                <div class="col-lg-6">
                    <img src="assets/images/e shopper Design.png" alt="E-Shopper" class="img-fluid">
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section py-5">
        <div class="container">
            <h2 class="text-center mb-5">Shop by Category</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="category-card text-center p-4">
                        <img src="assets/images/cat-1.jpg" alt="Electronics" class="img-fluid mb-3">
                        <h4>Electronics</h4>
                        <a href="shop.php?category=electronics" class="btn btn-outline-primary">Shop Now</a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="category-card text-center p-4">
                        <img src="assets/images/cat-2.jpg" alt="Fashion" class="img-fluid mb-3">
                        <h4>Fashion</h4>
                        <a href="shop.php?category=fashion" class="btn btn-outline-primary">Shop Now</a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="category-card text-center p-4">
                        <img src="assets/images/cat-3.jpg" alt="Home & Garden" class="img-fluid mb-3">
                        <h4>Home & Garden</h4>
                        <a href="shop.php?category=home" class="btn btn-outline-primary">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-products py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Featured Products</h2>
            <div class="row">
                <?php foreach ($featuredProducts as $product): ?>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="product-card h-100">
                        <div class="product-image">
                            <img src="assets/images/<?php echo $product->image; ?>" alt="<?php echo $product->name; ?>" class="img-fluid">
                        </div>
                        <div class="product-info p-3">
                            <h5 class="product-title"><?php echo $product->name; ?></h5>
                            <p class="product-description"><?php echo substr($product->description, 0, 100); ?>...</p>
                            <div class="product-price mb-3">
                                <span class="price">$<?php echo number_format($product->price, 2); ?></span>
                            </div>
                            <div class="product-actions">
                                <a href="shopdetail.php?id=<?php echo $product->_id; ?>" class="btn btn-outline-primary btn-sm">View Details</a>
                                <?php if ($auth->isLoggedIn()): ?>
                                <button class="btn btn-primary btn-sm add-to-cart" data-product-id="<?php echo $product->_id; ?>">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                                <?php else: ?>
                                <a href="login.php" class="btn btn-primary btn-sm">Login to Buy</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4">
                <a href="shop.php" class="btn btn-primary btn-lg">View All Products</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>E-Shopper</h5>
                    <p>Your trusted online shopping destination for quality products.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h5>Contact Us</h5>
                    <p>Email: info@eshopper.com<br>Phone: +1 234 567 890</p>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2024 E-Shopper. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add to cart functionality
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                addToCart(productId);
            });
        });

        function addToCart(productId) {
            fetch('api/cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'add',
                    product_id: productId,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Product added to cart!');
                    updateCartCount();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error adding product to cart');
            });
        }

        function updateCartCount() {
            fetch('api/cart.php?action=count')
            .then(response => response.json())
            .then(data => {
                const cartCount = document.querySelector('.cart-count');
                if (cartCount) {
                    cartCount.textContent = data.count;
                }
            });
        }

        // Update cart count on page load
        if (document.querySelector('.cart-count')) {
            updateCartCount();
        }
    </script>
</body>
</html>
