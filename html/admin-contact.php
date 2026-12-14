<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../PHP/connect/connectUserEstateAgency.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// Get role from DATABASE (so it always works even if session role is missing)
$stmt = $conn->prepare("SELECT first_name, role FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$user_id]);
$userRow = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$userRow) {
    echo "User not found.";
    exit;
}

$role = $userRow['role'] ?? '';
if ($role !== 'admin' && $role !== 'agent') {
    echo "Access denied. You must be an admin or agent.";
    exit;
}

// Fetch contact messages
$stmt = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Messages | Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../CSS/styles.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.html">
      <img src="../images/logo.png" alt="Keys to Dubai Logo" height="50">
    </a>

    <div class="ms-auto d-flex align-items-center">
      <span class="me-3">Hi, <strong><?= htmlspecialchars($userRow['first_name'] ?? 'Admin') ?></strong></span>
      <a href="../PHP/logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <h1 class="h3 mb-4">Contact Messages</h1>

  <?php if (empty($messages)): ?>
    <div class="alert alert-info">No messages yet.</div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th style="width:70px;">ID</th>
            <th style="width:180px;">Name</th>
            <th style="width:220px;">Email</th>
            <th>Message</th>
            <th style="width:170px;">Date</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($messages as $m): ?>
            <tr>
              <td><?= (int)$m['id'] ?></td>
              <td><?= htmlspecialchars($m['name']) ?></td>
              <td>
                <a href="mailto:<?= htmlspecialchars($m['email']) ?>">
                  <?= htmlspecialchars($m['email']) ?>
                </a>
              </td>
              <td style="white-space:pre-wrap;"><?= htmlspecialchars($m['message']) ?></td>
              <td><?= htmlspecialchars($m['created_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<footer class="bg-light text-center py-4 mt-5 border-top">
  <div class="container">
    <small>© 2025 Keys to Dubai. Admin Panel</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
