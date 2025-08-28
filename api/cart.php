<?php
header('Content-Type: application/json');
session_start();

require_once '../includes/auth.php';
require_once '../includes/cart.php';

$auth = new Auth();
$cartManager = new CartManager();

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'User not authenticated']);
    exit();
}

$userId = $_SESSION['user_id'];

// Handle different cart actions
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? 'get';
    
    switch ($action) {
        case 'get':
            $cart = $cartManager->getCart($userId);
            echo json_encode(['success' => true, 'cart' => $cart]);
            break;
            
        case 'count':
            $count = $cartManager->getCartItemCount($userId);
            echo json_encode(['success' => true, 'count' => $count]);
            break;
            
        case 'total':
            $total = $cartManager->getCartTotal($userId);
            echo json_encode(['success' => true, 'total' => $total]);
            break;
            
        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? '';
    
    switch ($action) {
        case 'add':
            $productId = $input['product_id'] ?? '';
            $quantity = $input['quantity'] ?? 1;
            
            if (empty($productId)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Product ID is required']);
                exit();
            }
            
            $result = $cartManager->addToCart($userId, $productId, $quantity);
            echo json_encode($result);
            break;
            
        case 'update':
            $productId = $input['product_id'] ?? '';
            $quantity = $input['quantity'] ?? 1;
            
            if (empty($productId)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Product ID is required']);
                exit();
            }
            
            $result = $cartManager->updateCartItem($userId, $productId, $quantity);
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Cart updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update cart']);
            }
            break;
            
        case 'remove':
            $productId = $input['product_id'] ?? '';
            
            if (empty($productId)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Product ID is required']);
                exit();
            }
            
            $result = $cartManager->removeFromCart($userId, $productId);
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Product removed from cart']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to remove product']);
            }
            break;
            
        case 'clear':
            $result = $cartManager->clearCart($userId);
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Cart cleared successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to clear cart']);
            }
            break;
            
        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>
