<?php
session_start();
require_once 'includes/auth.php';
require_once 'includes/products.php';

$auth = new Auth();
$productManager = new ProductManager();

// Get filter parameters
$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'newest';

// Get products based on filters
if (!empty($search)) {
    $products = $productManager->searchProducts($search);
} elseif (!empty($category)) {
    $products = $productManager->getProductsByCategory($category);
} else {
    $products = $productManager->getAllProducts(50);
}

// Sort products
if ($sort === 'price_low') {
    usort($products, function($a, $b) { return $a->price <=> $b->price; });
} elseif ($sort === 'price_high') {
    usort($products, function($a, $b) { return $b->price <=> $a->price; });
} elseif ($sort === 'name') {
    usort($products, function($a, $b) { return strcmp($a->name, $b->name); });
}

// Get unique categories for filter
$allProducts = $productManager->getAllProducts(1000);
$categories = array_unique(array_column($allProducts, 'category'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - E-Shopper</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/shop.css">
</head>
<body class="bg-light">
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
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="shop.php">Shop</a>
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

    <div class="container py-5">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="mb-3">
                    <i class="fas fa-store me-2"></i>Shop
                </h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Shop</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="row mb-4">
            <div class="col-lg-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Filters</h5>
                    </div>
                    <div class="card-body">
                        <!-- Search -->
                        <form method="GET" class="mb-3">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" 
                                       placeholder="Search products..." 
                                       value="<?php echo htmlspecialchars($search); ?>">
                                <button class="btn btn-outline-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>

                        <!-- Categories -->
                        <h6>Categories</h6>
                        <div class="list-group list-group-flush">
                            <a href="shop.php" class="list-group-item list-group-item-action <?php echo empty($category) ? 'active' : ''; ?>">
                                All Categories
                            </a>
                            <?php foreach ($categories as $cat): ?>
                            <a href="shop.php?category=<?php echo urlencode($cat); ?>" 
                               class="list-group-item list-group-item-action <?php echo $category === $cat ? 'active' : ''; ?>">
                                <?php echo ucfirst($cat); ?>
                            </a>
                            <?php endforeach; ?>
                        </div>

                        <!-- Sort -->
                        <h6 class="mt-3">Sort By</h6>
                        <select class="form-control" id="sort-select" onchange="updateSort()">
                            <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                            <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                            <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name A-Z</option>
                        </select>

                        <!-- Clear Filters -->
                        <?php if (!empty($category) || !empty($search)): ?>
                        <div class="mt-3">
                            <a href="shop.php" class="btn btn-outline-secondary btn-sm w-100">
                                <i class="fas fa-times me-2"></i>Clear Filters
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <!-- Results Info -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <p class="mb-0">
                        Showing <?php echo count($products); ?> product<?php echo count($products) !== 1 ? 's' : ''; ?>
                        <?php if (!empty($category)): ?>
                            in <?php echo ucfirst($category); ?>
                        <?php endif; ?>
                        <?php if (!empty($search)): ?>
                            for "<?php echo htmlspecialchars($search); ?>"
                        <?php endif; ?>
                    </p>
                </div>

                <?php if (empty($products)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No products found</h5>
                        <p class="text-muted">
                            <?php if (!empty($search)): ?>
                                No products match your search "<?php echo htmlspecialchars($search); ?>"
                            <?php elseif (!empty($category)): ?>
                                No products found in <?php echo ucfirst($category); ?>
                            <?php else: ?>
                                No products available at the moment
                            <?php endif; ?>
                        </p>
                        <a href="shop.php" class="btn btn-primary">View All Products</a>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($products as $product): ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card product-card h-100">
                                <div class="product-image">
                                    <img src="assets/images/<?php echo $product->image; ?>" 
                                         alt="<?php echo $product->name; ?>" 
                                         class="card-img-top">
                                    <div class="product-overlay">
                                        <a href="shopdetail.php?id=<?php echo $product->_id; ?>" 
                                           class="btn btn-outline-light btn-sm">
                                            <i class="fas fa-eye"></i> Quick View
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?php echo $product->name; ?></h5>
                                    <p class="card-text text-muted">
                                        <?php echo substr($product->description, 0, 100); ?>...
                                    </p>
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="h5 text-primary mb-0">$<?php echo number_format($product->price, 2); ?></span>
                                            <span class="badge bg-<?php echo $product->stock > 0 ? 'success' : 'danger'; ?>">
                                                <?php echo $product->stock > 0 ? 'In Stock' : 'Out of Stock'; ?>
                                            </span>
                                        </div>
                                        <div class="d-grid gap-2">
                                            <a href="shopdetail.php?id=<?php echo $product->_id; ?>" 
                                               class="btn btn-outline-primary">
                                                <i class="fas fa-info-circle me-2"></i>View Details
                                            </a>
                                            <?php if ($auth->isLoggedIn() && $product->stock > 0): ?>
                                            <button class="btn btn-primary add-to-cart" 
                                                    data-product-id="<?php echo $product->_id; ?>">
                                                <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                            </button>
                                            <?php elseif (!$auth->isLoggedIn()): ?>
                                            <a href="login.php" class="btn btn-primary">
                                                <i class="fas fa-sign-in-alt me-2"></i>Login to Buy
                                            </a>
                                            <?php else: ?>
                                            <button class="btn btn-secondary" disabled>
                                                <i class="fas fa-times me-2"></i>Out of Stock
                                            </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Update sort parameter in URL
        function updateSort() {
            const sortSelect = document.getElementById('sort-select');
            const currentUrl = new URL(window.location);
            currentUrl.searchParams.set('sort', sortSelect.value);
            window.location.href = currentUrl.toString();
        }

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
