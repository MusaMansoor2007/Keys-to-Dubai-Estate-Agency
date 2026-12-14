<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/connect/connectUserEstateAgency.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../html/login.html");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$property_id = isset($_POST['property_id']) ? (int)$_POST['property_id'] : 0;

if ($property_id <= 0) {
    echo "Invalid property id.";
    exit;
}

try {
    // Check if favourite already exists
    $stmt = $conn->prepare("SELECT property_id FROM favourites WHERE user_id = ? AND property_id = ? LIMIT 1");
    $stmt->execute([$user_id, $property_id]);
    $exists = (bool)$stmt->fetch();

    if ($exists) {
        // Remove favourite
        $stmt = $conn->prepare("DELETE FROM favourites WHERE user_id = ? AND property_id = ?");
        $stmt->execute([$user_id, $property_id]);
    } else {
        // Add favourite
        $stmt = $conn->prepare("INSERT INTO favourites (user_id, property_id, created_at) VALUES (?, ?, NOW())");
        $stmt->execute([$user_id, $property_id]);
    }

    // Go back to where the user came from (property page)
    $back = $_SERVER['HTTP_REFERER'] ?? ("../html/property.php?id=" . $property_id);
    header("Location: " . $back);
    exit;

} catch (Exception $e) {
    echo "<h1>Database error</h1>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
    exit;
}
