<?php
// PHP/connect/connectUserEstateAgency.php
// Central PDO connection used by all scripts in /PHP

$hostname = 'localhost';
$username = 'root';
$password = 'root';              // If your MySQL has NO password, change this to '' (empty string)
$database = 'dubai_estate_agency'; // Must match the DB name you created
$port     = 3306;                // Your MySQL port on Windows MAMP

try {
    $conn = new PDO(
        "mysql:host=$hostname;port=$port;dbname=$database;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
