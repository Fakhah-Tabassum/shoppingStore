<?php
require __DIR__ . '/vendor/autoload.php';

$client = new MongoDB\Client("mongodb://localhost:27017");

// connect to ecomerece DB
$database = $client->selectDatabase('ecomerece');
$collection = $database->selectCollection('users');

// fetch documents
$cursor = $collection->find();

echo "<h2>User List</h2>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Username</th><th>Email</th></tr>";

foreach ($cursor as $document) {
    $id = (string) $document['_id'];
    $username = $document['username'] ?? 'Unknown';
    $email = $document['email'] ?? 'Unknown';

    echo "<tr>";
    echo "<td>$id</td>";
    echo "<td>$username</td>";
    echo "<td>$email</td>";
    echo "</tr>";
}

echo "</table>";
