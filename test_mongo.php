<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/database.php';

echo '<h3>MongoDB Connection Test</h3>';
try {
	$db = new Database();
	$conn = $db->getConnection();
	$collections = iterator_to_array($conn->listCollections());
	echo '<p style="color:green;">Connected successfully to database.</p>';
	echo '<p>Collections:</p>';
	echo '<ul>';
	foreach ($collections as $c) {
		echo '<li>' . htmlspecialchars($c->getName()) . '</li>';
	}
	echo '</ul>';
} catch (Throwable $e) {
	http_response_code(500);
	echo '<p style="color:red;">Connection failed: ' . htmlspecialchars($e->getMessage()) . '</p>';
}
