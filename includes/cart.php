<?php
require_once 'config/database.php';
require_once 'includes/products.php';

class CartManager {
    private $db;
    private $users;
    private $productManager;
    
    public function __construct() {
        $this->db = new Database();
        $this->users = $this->db->getCollection('users');
        $this->productManager = new ProductManager();
    }
    
    public function addToCart($userId, $productId, $quantity = 1) {
        try {
            // Check if product exists and has enough stock
            $product = $this->productManager->getProductById($productId);
            if (!$product) {
                return ['success' => false, 'message' => 'Product not found'];
            }
            
            if ($product->stock < $quantity) {
                return ['success' => false, 'message' => 'Insufficient stock'];
            }
            
            // Get current user cart
            $user = $this->users->findOne(['_id' => new MongoDB\BSON\ObjectId($userId)]);
            $cart = $user->cart ?? [];
            
            // Check if product already in cart
            $productIndex = -1;
            foreach ($cart as $index => $item) {
                if ($item['product_id'] === $productId) {
                    $productIndex = $index;
                    break;
                }
            }
            
            if ($productIndex >= 0) {
                // Update quantity
                $cart[$productIndex]['quantity'] += $quantity;
            } else {
                // Add new product
                $cart[] = [
                    'product_id' => $productId,
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' => $product->image,
                    'quantity' => $quantity
                ];
            }
            
            // Update user cart
            $result = $this->users->updateOne(
                ['_id' => new MongoDB\BSON\ObjectId($userId)],
                ['$set' => ['cart' => $cart]]
            );
            
            if ($result->getModifiedCount() > 0) {
                return ['success' => true, 'message' => 'Product added to cart'];
            } else {
                return ['success' => false, 'message' => 'Failed to update cart'];
            }
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    public function getCart($userId) {
        try {
            $user = $this->users->findOne(['_id' => new MongoDB\BSON\ObjectId($userId)]);
            return $user->cart ?? [];
        } catch (Exception $e) {
            return [];
        }
    }
    
    public function updateCartItem($userId, $productId, $quantity) {
        try {
            if ($quantity <= 0) {
                return $this->removeFromCart($userId, $productId);
            }
            
            $user = $this->users->findOne(['_id' => new MongoDB\BSON\ObjectId($userId)]);
            $cart = $user->cart ?? [];
            
            foreach ($cart as $index => $item) {
                if ($item['product_id'] === $productId) {
                    $cart[$index]['quantity'] = $quantity;
                    break;
                }
            }
            
            $result = $this->users->updateOne(
                ['_id' => new MongoDB\BSON\ObjectId($userId)],
                ['$set' => ['cart' => $cart]]
            );
            
            return $result->getModifiedCount() > 0;
            
        } catch (Exception $e) {
            return false;
        }
    }
    
    public function removeFromCart($userId, $productId) {
        try {
            $user = $this->users->findOne(['_id' => new MongoDB\BSON\ObjectId($userId)]);
            $cart = $user->cart ?? [];
            
            $cart = array_filter($cart, function($item) use ($productId) {
                return $item['product_id'] !== $productId;
            });
            
            $result = $this->users->updateOne(
                ['_id' => new MongoDB\BSON\ObjectId($userId)],
                ['$set' => ['cart' => array_values($cart)]]
            );
            
            return $result->getModifiedCount() > 0;
            
        } catch (Exception $e) {
            return false;
        }
    }
    
    public function clearCart($userId) {
        try {
            $result = $this->users->updateOne(
                ['_id' => new MongoDB\BSON\ObjectId($userId)],
                ['$set' => ['cart' => []]]
            );
            
            return $result->getModifiedCount() > 0;
            
        } catch (Exception $e) {
            return false;
        }
    }
    
    public function getCartTotal($userId) {
        try {
            $cart = $this->getCart($userId);
            $total = 0;
            
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }
            
            return $total;
            
        } catch (Exception $e) {
            return 0;
        }
    }
    
    public function getCartItemCount($userId) {
        try {
            $cart = $this->getCart($userId);
            $count = 0;
            
            foreach ($cart as $item) {
                $count += $item['quantity'];
            }
            
            return $count;
            
        } catch (Exception $e) {
            return 0;
        }
    }
}
?>
