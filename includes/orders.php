<?php
require_once 'config/database.php';
require_once 'includes/cart.php';

class OrderManager {
    private $db;
    private $orders;
    private $users;
    private $cartManager;
    
    public function __construct() {
        $this->db = new Database();
        $this->orders = $this->db->getCollection('orders');
        $this->users = $this->db->getCollection('users');
        $this->cartManager = new CartManager();
    }
    
    public function createOrder($userId, $shippingAddress, $paymentMethod) {
        try {
            // Get user cart
            $cart = $this->cartManager->getCart($userId);
            if (empty($cart)) {
                return ['success' => false, 'message' => 'Cart is empty'];
            }
            
            // Calculate total
            $total = $this->cartManager->getCartTotal($userId);
            
            // Create order
            $orderData = [
                'user_id' => $userId,
                'items' => $cart,
                'total_amount' => $total,
                'shipping_address' => $shippingAddress,
                'payment_method' => $paymentMethod,
                'status' => 'pending',
                'created_at' => new MongoDB\BSON\UTCDateTime(),
                'updated_at' => new MongoDB\BSON\UTCDateTime()
            ];
            
            $result = $this->orders->insertOne($orderData);
            
            if ($result->getInsertedCount() > 0) {
                // Clear cart after successful order
                $this->cartManager->clearCart($userId);
                
                // Add order to user's order history
                $this->users->updateOne(
                    ['_id' => new MongoDB\BSON\ObjectId($userId)],
                    ['$push' => ['orders' => (string)$result->getInsertedId()]]
                );
                
                return [
                    'success' => true, 
                    'message' => 'Order created successfully',
                    'order_id' => (string)$result->getInsertedId()
                ];
            } else {
                return ['success' => false, 'message' => 'Failed to create order'];
            }
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    public function getOrderById($orderId) {
        try {
            return $this->orders->findOne(['_id' => new MongoDB\BSON\ObjectId($orderId)]);
        } catch (Exception $e) {
            return null;
        }
    }
    
    public function getUserOrders($userId, $limit = 20) {
        try {
            $cursor = $this->orders->find(
                ['user_id' => $userId],
                ['limit' => $limit, 'sort' => ['created_at' => -1]]
            );
            return iterator_to_array($cursor);
        } catch (Exception $e) {
            return [];
        }
    }
    
    public function getAllOrders($limit = 50, $skip = 0) {
        try {
            $cursor = $this->orders->find(
                [],
                ['limit' => $limit, 'skip' => $skip, 'sort' => ['created_at' => -1]]
            );
            return iterator_to_array($cursor);
        } catch (Exception $e) {
            return [];
        }
    }
    
    public function updateOrderStatus($orderId, $status) {
        try {
            $result = $this->orders->updateOne(
                ['_id' => new MongoDB\BSON\ObjectId($orderId)],
                [
                    '$set' => [
                        'status' => $status,
                        'updated_at' => new MongoDB\BSON\UTCDateTime()
                    ]
                ]
            );
            
            return $result->getModifiedCount() > 0;
            
        } catch (Exception $e) {
            return false;
        }
    }
    
    public function getOrdersByStatus($status, $limit = 50) {
        try {
            $cursor = $this->orders->find(
                ['status' => $status],
                ['limit' => $limit, 'sort' => ['created_at' => -1]]
            );
            return iterator_to_array($cursor);
        } catch (Exception $e) {
            return [];
        }
    }
    
    public function getOrderStatistics() {
        try {
            $stats = [
                'total_orders' => $this->orders->countDocuments([]),
                'pending_orders' => $this->orders->countDocuments(['status' => 'pending']),
                'completed_orders' => $this->orders->countDocuments(['status' => 'completed']),
                'cancelled_orders' => $this->orders->countDocuments(['status' => 'cancelled']),
                'total_revenue' => 0
            ];
            
            // Calculate total revenue from completed orders
            $completedOrders = $this->orders->find(['status' => 'completed']);
            foreach ($completedOrders as $order) {
                $stats['total_revenue'] += $order->total_amount;
            }
            
            return $stats;
            
        } catch (Exception $e) {
            return [];
        }
    }
}
?>
