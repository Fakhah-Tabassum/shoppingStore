<?php
session_start();
require_once 'includes/auth.php';
require_once 'includes/products.php';
require_once 'includes/orders.php';

$auth = new Auth();

// Check if user is logged in and is admin
if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    header("Location: login.php");
    exit();
}

$productManager = new ProductManager();
$orderManager = new OrderManager();

// Get statistics
$stats = $orderManager->getOrderStatistics();
$recentProducts = $productManager->getAllProducts(5);
$recentOrders = $orderManager->getAllOrders(5);

// Handle product actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_product':
                $result = $productManager->addProduct(
                    $_POST['name'],
                    $_POST['description'],
                    $_POST['price'],
                    $_POST['category'],
                    $_POST['image'],
                    $_POST['stock'],
                    $_SESSION['user_id']
                );
                if ($result['success']) {
                    $success_message = "Product added successfully!";
                } else {
                    $error_message = "Error: " . $result['message'];
                }
                break;
                
            case 'update_order_status':
                $orderManager->updateOrderStatus($_POST['order_id'], $_POST['status']);
                $success_message = "Order status updated!";
                break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - E-Shopper</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: #343a40;
        }
        .sidebar .nav-link {
            color: #adb5bd;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background: #495057;
        }
        .main-content {
            margin-left: 250px;
        }
        .stat-card {
            background: linear-gradient(45deg, #007bff, #0056b3);
            color: white;
            border-radius: 10px;
        }
        .stat-card.success {
            background: linear-gradient(45deg, #28a745, #1e7e34);
        }
        .stat-card.warning {
            background: linear-gradient(45deg, #ffc107, #e0a800);
        }
        .stat-card.danger {
            background: linear-gradient(45deg, #dc3545, #c82333);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar position-fixed" style="width: 250px;">
        <div class="p-3">
            <h4 class="text-white">Admin Panel</h4>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link active" href="#dashboard" data-bs-toggle="tab">
                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
            </a>
            <a class="nav-link" href="#products" data-bs-toggle="tab">
                <i class="fas fa-box me-2"></i>Products
            </a>
            <a class="nav-link" href="#orders" data-bs-toggle="tab">
                <i class="fas fa-shopping-cart me-2"></i>Orders
            </a>
            <a class="nav-link" href="#users" data-bs-toggle="tab">
                <i class="fas fa-users me-2"></i>Users
            </a>
            <a class="nav-link" href="index.php">
                <i class="fas fa-home me-2"></i>Back to Site
            </a>
            <a class="nav-link" href="logout.php">
                <i class="fas fa-sign-out-alt me-2"></i>Logout
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid p-4">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
                <span class="text-muted"><?php echo date('F j, Y'); ?></span>
            </div>

            <!-- Messages -->
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <!-- Tab Content -->
            <div class="tab-content">
                <!-- Dashboard Tab -->
                <div class="tab-pane fade show active" id="dashboard">
                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card stat-card text-white p-3">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4><?php echo $stats['total_orders'] ?? 0; ?></h4>
                                        <p class="mb-0">Total Orders</p>
                                    </div>
                                    <i class="fas fa-shopping-cart fa-2x"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card stat-card success text-white p-3">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4>$<?php echo number_format($stats['total_revenue'] ?? 0, 2); ?></h4>
                                        <p class="mb-0">Total Revenue</p>
                                    </div>
                                    <i class="fas fa-dollar-sign fa-2x"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card stat-card warning text-white p-3">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4><?php echo $stats['pending_orders'] ?? 0; ?></h4>
                                        <p class="mb-0">Pending Orders</p>
                                    </div>
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card stat-card danger text-white p-3">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4><?php echo $stats['cancelled_orders'] ?? 0; ?></h4>
                                        <p class="mb-0">Cancelled Orders</p>
                                    </div>
                                    <i class="fas fa-times-circle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Recent Products</h5>
                                </div>
                                <div class="card-body">
                                    <?php foreach ($recentProducts as $product): ?>
                                    <div class="d-flex align-items-center mb-3">
                                        <img src="assets/images/<?php echo $product->image; ?>" 
                                             alt="<?php echo $product->name; ?>" 
                                             style="width: 50px; height: 50px; object-fit: cover;" 
                                             class="me-3">
                                        <div>
                                            <h6 class="mb-0"><?php echo $product->name; ?></h6>
                                            <small class="text-muted">$<?php echo number_format($product->price, 2); ?></small>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Recent Orders</h5>
                                </div>
                                <div class="card-body">
                                    <?php foreach ($recentOrders as $order): ?>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h6 class="mb-0">Order #<?php echo substr($order->_id, -6); ?></h6>
                                            <small class="text-muted">$<?php echo number_format($order->total_amount, 2); ?></small>
                                        </div>
                                        <span class="badge bg-<?php echo $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning' : 'danger'); ?>">
                                            <?php echo ucfirst($order->status); ?>
                                        </span>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Tab -->
                <div class="tab-pane fade" id="products">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Product Management</h5>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
                                <i class="fas fa-plus"></i> Add Product
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Image</th>
                                            <th>Name</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th>Stock</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentProducts as $product): ?>
                                        <tr>
                                            <td>
                                                <img src="assets/images/<?php echo $product->image; ?>" 
                                                     alt="<?php echo $product->name; ?>" 
                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                            </td>
                                            <td><?php echo $product->name; ?></td>
                                            <td><?php echo $product->category; ?></td>
                                            <td>$<?php echo number_format($product->price, 2); ?></td>
                                            <td><?php echo $product->stock; ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary">Edit</button>
                                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Orders Tab -->
                <div class="tab-pane fade" id="orders">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Order Management</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Customer</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentOrders as $order): ?>
                                        <tr>
                                            <td>#<?php echo substr($order->_id, -6); ?></td>
                                            <td><?php echo $order->user_id; ?></td>
                                            <td>$<?php echo number_format($order->total_amount, 2); ?></td>
                                            <td>
                                                <select class="form-select form-select-sm order-status" 
                                                        data-order-id="<?php echo $order->_id; ?>">
                                                    <option value="pending" <?php echo $order->status === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="processing" <?php echo $order->status === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                                    <option value="completed" <?php echo $order->status === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                    <option value="cancelled" <?php echo $order->status === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                </select>
                                            </td>
                                            <td><?php echo date('M j, Y', $order->created_at->toDateTime()->getTimestamp()); ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary">View</button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Users Tab -->
                <div class="tab-pane fade" id="users">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">User Management</h5>
                        </div>
                        <div class="card-body">
                            <p class="text-muted">User management features will be implemented here.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add_product">
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Product Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="price" class="form-label">Price</label>
                                    <input type="number" class="form-control" id="price" name="price" step="0.01" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="stock" class="form-label">Stock</label>
                                    <input type="number" class="form-control" id="stock" name="stock" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-control" id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="electronics">Electronics</option>
                                <option value="fashion">Fashion</option>
                                <option value="home">Home & Garden</option>
                                <option value="sports">Sports</option>
                                <option value="books">Books</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="image" class="form-label">Image Filename</label>
                            <input type="text" class="form-control" id="image" name="image" 
                                   placeholder="e.g., product-1.jpg" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Handle order status updates
        document.querySelectorAll('.order-status').forEach(select => {
            select.addEventListener('change', function() {
                const orderId = this.getAttribute('data-order-id');
                const newStatus = this.value;
                
                fetch('admin.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=update_order_status&order_id=${orderId}&status=${newStatus}`
                })
                .then(response => response.text())
                .then(() => {
                    // Reload page to show updated status
                    location.reload();
                });
            });
        });
    </script>
</body>
</html>
