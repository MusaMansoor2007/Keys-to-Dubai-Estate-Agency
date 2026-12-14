<?php
session_start();
require_once __DIR__ . '/connect/connectUserEstateAgency.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        $errors[] = "Incorrect email or password.";
    } else {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['role'] = $user['role'];

        header("Location: http://localhost/DubaiEstateAgency/html/index.html");
        exit;
    }
}
?>
<!doctype html>
<html>
<body>
<h1>Login Error</h1>
<ul>
<?php foreach ($errors as $e): ?>
  <li><?= htmlspecialchars($e) ?></li>
<?php endforeach; ?>
</ul>
<a href="http://localhost/DubaiEstateAgency/html/login.html">Back</a>
</body>
</html>
