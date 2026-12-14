<?php
session_start();

require_once __DIR__ . '/connect/connectUserEstateAgency.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $first_name = trim($_POST['first_name'] ?? '');
    $last_name  = trim($_POST['last_name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $password   = $_POST['password'] ?? '';
    $password2  = $_POST['password_confirm'] ?? '';

    if ($first_name === '') $errors[] = "First name is required.";
    if ($last_name === '')  $errors[] = "Surname is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email required.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
    if ($password !== $password2) $errors[] = "Passwords do not match.";

    if (!$errors) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errors[] = "Email already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO users (first_name, last_name, email, password_hash, phone, role)
                VALUES (:f, :l, :e, :p, :ph, 'customer')
            ");

            $stmt->execute([
                ':f' => $first_name,
                ':l' => $last_name,
                ':e' => $email,
                ':p' => $hash,
                ':ph' => $phone,
            ]);

            $_SESSION['user_id'] = $conn->lastInsertId();
            $_SESSION['first_name'] = $first_name;
            $_SESSION['role'] = "customer";

            header("Location: http://localhost/DubaiEstateAgency/html/index.html");
            exit;
        }
    }
}
?>
<!doctype html>
<html>
<body>
<h1>Signup Error</h1>
<ul>
<?php foreach ($errors as $e): ?>
  <li><?= htmlspecialchars($e) ?></li>
<?php endforeach; ?>
</ul>
<a href="http://localhost/DubaiEstateAgency/html/signup.html">Back</a>
</body>
</html>
