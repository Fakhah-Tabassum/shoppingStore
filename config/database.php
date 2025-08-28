<?php
// MongoDB Configuration

// Ensure Composer autoload is loaded (required for MongoDB\Client)
$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoloadPath)) {
    require_once $autoloadPath;
}

class Database {
    private $host = 'localhost';
    private $port = '27017';
    private $database = 'ecommerce';
    private $connection;
    
    public function __construct() {
        try {
            // Allow override via full connection string if defined
            // Example: mongodb://localhost:27017 or mongodb+srv://user:pass@cluster/db?retryWrites=true&w=majority
            $uri = getenv('MONGODB_URI');
            if (!$uri || trim($uri) === '') {
                $uri = "mongodb://{$this->host}:{$this->port}";
            }

            if (!class_exists('MongoDB\\Client')) {
                throw new Exception('MongoDB PHP library not found. Run "composer install" and ensure ext-mongodb is enabled.');
            }

            $this->connection = new MongoDB\Client($uri);
            $this->database = $this->connection->selectDatabase($this->database);
        } catch (Exception $e) {
            http_response_code(500);
            die('Database connection failed: ' . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->database;
    }
    
    public function getCollection($collectionName) {
        return $this->database->selectCollection($collectionName);
    }
}
?>
