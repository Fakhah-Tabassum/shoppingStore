<?php
require __DIR__ . '/vendor/autoload.php';

$client = new MongoDB\Client("mongodb://localhost:27017");

// List all databases
echo "<h2>Databases:</h2>";
foreach ($client->listDatabases() as $db) {
    echo $db->getName() . "<br>";
}
