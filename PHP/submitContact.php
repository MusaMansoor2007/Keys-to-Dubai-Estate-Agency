<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/connect/connectUserEstateAgency.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../html/contact.html");
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

$errors = [];

if ($name === '') $errors[] = "Name is required";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email required";
if ($message === '') $errors[] = "Message cannot be empty";

if ($errors) {
    echo "<h1>Contact form error</h1><ul>";
    foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>";
    echo "</ul><a href='../html/contact.html'>Go back</a>";
    exit;
}

$stmt = $conn->prepare("
    INSERT INTO contact_messages (name, email, message, created_at)
    VALUES (?, ?, ?, NOW())
");
$stmt->execute([$name, $email, $message]);

header("Location: ../html/contact-success.html");
exit;
