<?php
session_start();
require_once __DIR__ . '/../PHP/connect/connectUserEstateAgency.php';

// Read filter values from GET
$q         = trim($_GET['q'] ?? '');
$locationF = trim($_GET['location'] ?? '');
$minPrice  = trim($_GET['min_price'] ?? '');
$maxPrice  = trim($_GET['max_price'] ?? '');
$minBeds   = trim($_GET['min_beds'] ?? '');

// Build SQL with filters
$where  = ["p.type = 'sale'"];
$params = [];

// Keyword search (title, location, description)
if ($q !== '') {
    $where[]         = "(p.title LIKE :q OR p.location LIKE :q OR p.description LIKE :q)";
    $params[':q']    = '%' . $q . '%';
}

// Location filter
if ($locationF !== '') {
    $where[]             = "p.location LIKE :loc";
    $params[':loc']      = '%' . $locationF . '%';
}

// Min price
if ($minPrice !== '' && is_numeric($minPrice)) {
    $where[]             = "p.price >= :min_price";
    $params[':min_price'] = (float)$minPrice;
}

// Max price
if ($maxPrice !== '' && is_numeric($maxPrice)) {
    $where[]             = "p.price <= :max_price";
    $params[':max_price'] = (float)$maxPrice;
}

// Min bedrooms
if ($minBeds !== '' && ctype_digit($minBeds)) {
    $where[]            = "p.bedrooms >= :min_beds";
    $params[':min_beds'] = (int)$minBeds;
}

$sql = "
    SELECT p.*, u.first_name, u.last_name
    FROM properties p
    LEFT JOIN users u ON p.listed_by = u.id
    WHERE " . implode(' AND ', $where) . "
    ORDER BY p.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$properties = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>For Sale | Keys to Dubai</title>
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
  <h1 class="mb-4">Properties For Sale</h1>

  <!-- FILTER FORM -->
  <form method="get" action="for-sale.php" class="row g-3 mb-4">
    <div class="col-md-4">
      <label class="form-label">Keyword</label>
      <input type="text"
             name="q"
             class="form-control"
             placeholder="Search by title, location..."
             value="<?= htmlspecialchars($q) ?>">
    </div>
    <div class="col-md-3">
      <label class="form-label">Location</label>
      <input type="text"
             name="location"
             class="form-control"
             placeholder="e.g. Dubai Marina"
             value="<?= htmlspecialchars($locationF) ?>">
    </div>
    <div class="col-md-2">
      <label class="form-label">Min Price (AED)</label>
      <input type="number"
             name="min_price"
             class="form-control"
             value="<?= htmlspecialchars($minPrice) ?>">
    </div>
    <div class="col-md-2">
      <label class="form-label">Max Price (AED)</label>
      <input type="number"
             name="max_price"
             class="form-control"
             value="<?= htmlspecialchars($maxPrice) ?>">
    </div>
    <div class="col-md-1">
      <label class="form-label">Min Beds</label>
      <input type="number"
             name="min_beds"
             class="form-control"
             value="<?= htmlspecialchars($minBeds) ?>">
    </div>
    <div class="col-12 d-flex gap-2">
      <button class="btn btn-primary">Apply Filters</button>
      <a href="for-sale.php" class="btn btn-outline-secondary">Clear</a>
    </div>
  </form>

  <?php if (empty($properties)): ?>
    <p>No properties match your filters.</p>
  <?php else: ?>
    <p class="text-muted mb-3">
      Showing <?= count($properties) ?> property<?= count($properties) === 1 ? '' : 'ies' ?> for sale.
    </p>
    <div class="row g-4">
      <?php foreach ($properties as $prop): ?>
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
              <small class="text-muted">
                <?php if (!empty($prop['first_name'])): ?>
                  Listed by <?= htmlspecialchars($prop['first_name']) ?>
                <?php else: ?>
                  Listed
                <?php endif; ?>
              </small>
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
