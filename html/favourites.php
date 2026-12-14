<?php
session_start();
require_once __DIR__ . '/../PHP/connect/connectUserEstateAgency.php';

// Must be logged in to see favourites
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// Fetch favourite properties for this user
$stmt = $conn->prepare("
    SELECT p.*, f.created_at AS favourited_at
    FROM favourites f
    JOIN properties p ON f.property_id = p.id
    WHERE f.user_id = ?
    ORDER BY f.created_at DESC
");
$stmt->execute([$user_id]);
$favProperties = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Favourites | Keys to Dubai</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Your custom CSS -->
  <link href="../CSS/styles.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.html">
      <img src="../images/logo.png" alt="Keys to Dubai Logo" height="50">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="for-sale.php">For Sale</a></li>
        <li class="nav-item"><a class="nav-link" href="to-rent.php">To Rent</a></li>
        <li class="nav-item"><a class="nav-link" href="favourites.php">Favourites</a></li>
        <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
      </ul>
      <div class="d-flex">
        <a href="login.html" class="btn btn-outline-primary me-2">Login</a>
        <a href="signup.html" class="btn btn-primary">Sign Up</a>
      </div>
    </div>
  </div>
</nav>

<div class="container py-5">
  <h1 class="mb-4">My Favourites</h1>

  <?php if (empty($favProperties)): ?>
    <p>You have no favourite properties yet.</p>
    <p>Browse the <a href="for-sale.php">For Sale</a> or <a href="to-rent.php">To Rent</a> page and add some!</p>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($favProperties as $prop): ?>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <?php if (!empty($prop['main_image'])): ?>
              <img src="<?= htmlspecialchars($prop['main_image']) ?>"
                   class="card-img-top"
                   alt="Property image">
            <?php else: ?>
              <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height:200px;">
                <span class="text-muted">No image</span>
              </div>
            <?php endif; ?>

            <div class="card-body">
              <h5 class="card-title">
                <?= htmlspecialchars($prop['title']) ?>
              </h5>
              <p class="card-text mb-1">
                <strong>AED <?= number_format((float)$prop['price'], 0) ?></strong>
              </p>
              <p class="card-text small text-muted mb-1">
                <?= htmlspecialchars($prop['location']) ?>
              </p>
              <p class="card-text small text-muted">
                <?= $prop['bedrooms'] ? (int)$prop['bedrooms'] . ' bed · ' : '' ?>
                <?= $prop['bathrooms'] ? (int)$prop['bathrooms'] . ' bath · ' : '' ?>
                <?= $prop['area'] ? (int)$prop['area'] . ' sqft' : '' ?>
              </p>
            </div>

            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
              <a href="property.php?id=<?= (int)$prop['id'] ?>" class="btn btn-sm btn-primary">
                View details
              </a>
              <small class="text-muted">Saved on <?= htmlspecialchars($prop['favourited_at']) ?></small>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<footer class="bg-light text-center py-4 mt-5 border-top">
  <div class="container">
    <small>© 2025 Keys to Dubai. All rights reserved.</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
