<?php
session_start();
require_once 'includes/auth.php';
require_once 'includes/orders.php';

$auth = new Auth();

// Redirect if not logged in
if (!$auth->isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user = $auth->getCurrentUser();
$orderManager = new OrderManager();
$userOrders = $orderManager->getUserOrders($_SESSION['user_id'], 5);

$error = '';
$success = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'update_profile') {
        // Here you would typically update the user profile
        $success = "Profile updated successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - E-Shopper</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .dashboard-card {
            transition: transform 0.2s;
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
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
    </style>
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
                        <a class="nav-link" href="shop.php">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">Cart</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?php echo $_SESSION['user_name']; ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item active" href="dashboard.php">Dashboard</a></li>
                            <li><a class="dropdown-item" href="orders.php">My Orders</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <!-- Welcome Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card dashboard-card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-user-circle fa-4x text-primary mb-3"></i>
                        <h2>Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 👋</h2>
                        <p class="text-muted">Manage your account, view orders, and track your shopping activity</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card stat-card text-white p-3 dashboard-card">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4><?php echo count($userOrders); ?></h4>
                            <p class="mb-0">Total Orders</p>
                        </div>
                        <i class="fas fa-shopping-bag fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card success text-white p-3 dashboard-card">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4><?php echo count(array_filter($userOrders, function($order) { return $order->status === 'completed'; })); ?></h4>
                            <p class="mb-0">Completed Orders</p>
                        </div>
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card warning text-white p-3 dashboard-card">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4><?php echo count(array_filter($userOrders, function($order) { return $order->status === 'pending'; })); ?></h4>
                            <p class="mb-0">Pending Orders</p>
                        </div>
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Profile Information -->
            <div class="col-lg-4 mb-4">
                <div class="card dashboard-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-user me-2"></i>Profile Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <img src="assets/images/user.jpg" alt="Profile" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Full Name</label>
                            <p class="mb-0"><?php echo htmlspecialchars($user->name ?? 'N/A'); ?></p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <p class="mb-0"><?php echo htmlspecialchars($user->email ?? 'N/A'); ?></p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Phone</label>
                            <p class="mb-0"><?php echo htmlspecialchars($user->phone ?? 'N/A'); ?></p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Address</label>
                            <p class="mb-0"><?php echo htmlspecialchars($user->address ?? 'N/A'); ?></p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Member Since</label>
                            <p class="mb-0">
                                <?php 
                                if (isset($user->created_at)) {
                                    echo date('F j, Y', $user->created_at->toDateTime()->getTimestamp());
                                } else {
                                    echo 'N/A';
                                }
                                ?>
                            </p>
                        </div>
                        
                        <button class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <i class="fas fa-edit me-2"></i>Edit Profile
                        </button>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="col-lg-8">
                <div class="card dashboard-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-shopping-bag me-2"></i>Recent Orders
                        </h5>
                        <a href="orders.php" class="btn btn-outline-primary btn-sm">View All Orders</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($userOrders)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-shopping-bag fa-2x text-muted mb-3"></i>
                                <h6 class="text-muted">No orders yet</h6>
                                <p class="text-muted">Start shopping to see your orders here!</p>
                                <a href="shop.php" class="btn btn-primary">Start Shopping</a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Date</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($userOrders as $order): ?>
                                        <tr>
                                            <td>
                                                <strong>#<?php echo substr($order->_id, -6); ?></strong>
                                            </td>
                                            <td>
                                                <?php 
                                                if (isset($order->created_at)) {
                                                    echo date('M j, Y', $order->created_at->toDateTime()->getTimestamp());
                                                } else {
                                                    echo 'N/A';
                                                }
                                                ?>
                                            </td>
                                            <td>$<?php echo number_format($order->total_amount, 2); ?></td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $order->status === 'completed' ? 'success' : 
                                                        ($order->status === 'pending' ? 'warning' : 
                                                        ($order->status === 'processing' ? 'info' : 'danger')); 
                                                ?>">
                                                    <?php echo ucfirst($order->status); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="orders.php?id=<?php echo $order->_id; ?>" class="btn btn-outline-primary btn-sm">
                                                    View Details
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mt-4">
                    <div class="col-md-6 mb-3">
                        <div class="card dashboard-card h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-shopping-cart fa-3x text-primary mb-3"></i>
                                <h5>Continue Shopping</h5>
                                <p class="text-muted">Browse our latest products and add them to your cart</p>
                                <a href="shop.php" class="btn btn-primary">Go to Shop</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card dashboard-card h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-heart fa-3x text-danger mb-3"></i>
                                <h5>Wishlist</h5>
                                <p class="text-muted">Save your favorite products for later</p>
                                <a href="#" class="btn btn-outline-danger">View Wishlist</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update_profile">
                        
                        <div class="mb-3">
                            <label for="edit_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="edit_name" name="name" 
                                   value="<?php echo htmlspecialchars($user->name ?? ''); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="edit_phone" name="phone" 
                                   value="<?php echo htmlspecialchars($user->phone ?? ''); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_address" class="form-label">Address</label>
                            <textarea class="form-control" id="edit_address" name="address" rows="3" required><?php echo htmlspecialchars($user->address ?? ''); ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
