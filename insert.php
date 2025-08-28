<?php
require __DIR__ . '/vendor/autoload.php';

$client = new MongoDB\Client("mongodb://localhost:27017");

// ✅ Always use "ecomerece" (not ecomm or securehome)
$database = $client->selectDatabase('ecomerece');
$collection = $database->selectCollection('users');

// Insert one document
$result = $collection->insertOne([
    'username' => 'firstuser',
    'email' => 'firstuser@example.com'
]);

echo "✅ Inserted into database: " . $database->getDatabaseName() . "<br>";
echo "✅ Collection: " . $collection->getCollectionName() . "<br>";
echo "✅ Inserted ID: " . $result->getInsertedId() . "<br>";
