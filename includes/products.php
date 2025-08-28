<?php
require_once 'config/database.php';

class ProductManager {
    private $db;
    private $products;
    
    public function __construct() {
        $this->db = new Database();
        $this->products = $this->db->getCollection('products');
    }
    
    public function addProduct($name, $description, $price, $category, $image, $stock, $adminId) {
        $productData = [
            'name' => $name,
            'description' => $description,
            'price' => (float)$price,
            'category' => $category,
            'image' => $image,
            'stock' => (int)$stock,
            'admin_id' => $adminId,
            'created_at' => new MongoDB\BSON\UTCDateTime(),
            'status' => 'active'
        ];
        
        try {
            $result = $this->products->insertOne($productData);
            return ['success' => true, 'product_id' => (string)$result->getInsertedId()];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    public function getAllProducts($limit = 20, $skip = 0) {
        try {
            $cursor = $this->products->find(
                ['status' => 'active'],
                ['limit' => $limit, 'skip' => $skip, 'sort' => ['created_at' => -1]]
            );
            return iterator_to_array($cursor);
        } catch (Exception $e) {
            return [];
        }
    }
    
    public function getProductById($productId) {
        try {
            return $this->products->findOne(['_id' => new MongoDB\BSON\ObjectId($productId)]);
        } catch (Exception $e) {
            return null;
        }
    }
    
    public function getProductsByCategory($category, $limit = 20) {
        try {
            $cursor = $this->products->find(
                ['category' => $category, 'status' => 'active'],
                ['limit' => $limit, 'sort' => ['created_at' => -1]]
            );
            return iterator_to_array($cursor);
        } catch (Exception $e) {
            return [];
        }
    }
    
    public function searchProducts($query, $limit = 20) {
        try {
            $cursor = $this->products->find(
                [
                    '$or' => [
                        ['name' => ['$regex' => $query, '$options' => 'i']],
                        ['description' => ['$regex' => $query, '$options' => 'i']]
                    ],
                    'status' => 'active'
                ],
                ['limit' => $limit, 'sort' => ['created_at' => -1]]
            );
            return iterator_to_array($cursor);
        } catch (Exception $e) {
            return [];
        }
    }
    
    public function updateProduct($productId, $updateData) {
        try {
            $result = $this->products->updateOne(
                ['_id' => new MongoDB\BSON\ObjectId($productId)],
                ['$set' => $updateData]
            );
            return $result->getModifiedCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }
    
    public function deleteProduct($productId) {
        try {
            $result = $this->products->updateOne(
                ['_id' => new MongoDB\BSON\ObjectId($productId)],
                ['$set' => ['status' => 'deleted']]
            );
            return $result->getModifiedCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }
    
    public function updateStock($productId, $quantity) {
        try {
            $result = $this->products->updateOne(
                ['_id' => new MongoDB\BSON\ObjectId($productId)],
                ['$inc' => ['stock' => -$quantity]]
            );
            return $result->getModifiedCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }
}
?>
