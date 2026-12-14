<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../PHP/connect/connectUserEstateAgency.php';

// Helper: check if a table exists
function tableExists(PDO $conn, string $table): bool {
    try {
        $db = $conn->query("SELECT DATABASE()")->fetchColumn();
        $stmt = $conn->prepare("
            SELECT COUNT(*)
            FROM information_schema.tables
            WHERE table_schema = ? AND table_name = ?
        ");
        $stmt->execute([$db, $table]);
        return (int)$stmt->fetchColumn() > 0;
    } catch (Exception $e) {
        return false;
    }
}

// Get property ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo "Invalid property ID";
    exit;
}

// Fetch property
$stmt = $conn->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->execute([$id]);
$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$property) {
    echo "Property not found";
    exit;
}

// Fetch extra images (optional)
$extraImages = [];
if (tableExists($conn, 'property_images')) {
    try {
        $stmtImg = $conn->prepare("
            SELECT image_path
            FROM property_images
            WHERE property_id = ?
            ORDER BY id ASC
        ");
        $stmtImg->execute([$id]);
        $extraImages = $stmtImg->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $extraImages = [];
    }
}

// Favourites support (optional)
$favouritesEnabled = tableExists($conn, 'favourites');
$isFavourite = false;

if ($favouritesEnabled && isset($_SESSION['user_id'])) {
    $user_id = (int)$_SESSION['user_id'];

    // IMPORTANT: favourites table uses user_id + property_id (no id column)
    $stmtFav = $conn->prepare("
        SELECT property_id
        FROM favourites
        WHERE user_id = ? AND property_id = ?
        LIMIT 1
    ");
    $stmtFav->execute([$user_id, $id]);
    $isFavourite = (bool)$stmtFav->fetch();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($property['title']) ?> | Keys to Dubai</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Your CSS -->
  <link href="../CSS/styles.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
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

<!-- MAIN CONTENT -->
<div class="container page-wrap">
  <div class="row g-4">

    <!-- IMAGES -->
    <div class="col-md-7">
      <?php if (!empty($property['main_image'])): ?>
        <img src="<?= htmlspecialchars($property['main_image']) ?>"
             class="img-fluid rounded mb-3"
             alt="Main property image">
      <?php else: ?>
        <div class="bg-light d-flex align-items-center justify-content-center rounded mb-3" style="height:320px;">
          <span class="text-muted">No main image</span>
        </div>
      <?php endif; ?>

      <?php if (!empty($extraImages)): ?>
        <h5 class="mt-3 mb-2">More photos</h5>
        <div class="row g-2">
          <?php foreach ($extraImages as $img): ?>
            <div class="col-4">
              <img src="<?= htmlspecialchars($img['image_path']) ?>"
                   class="img-fluid rounded"
                   alt="Property image">
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- DETAILS -->
    <div class="col-md-5">
      <h1 class="h3 mb-2"><?= htmlspecialchars($property['title']) ?></h1>

      <p class="h4 text-primary mb-2">
        AED <?= number_format((float)$property['price'], 0) ?>
        <?php if (($property['type'] ?? '') === 'rent'): ?>
          <small class="text-muted"> / year</small>
        <?php endif; ?>
      </p>

      <p class="text-muted mb-3"><?= htmlspecialchars($property['location']) ?></p>

      <div class="card p-3 mb-3">
        <div><strong>Bedrooms:</strong> <?= $property['bedrooms'] ?: '—' ?></div>
        <div><strong>Bathrooms:</strong> <?= $property['bathrooms'] ?: '—' ?></div>
        <div><strong>Area:</strong> <?= $property['area'] ? $property['area'] . ' sqft' : '—' ?></div>
      </div>

      <h5>Description</h5>
      <p><?= nl2br(htmlspecialchars($property['description'])) ?></p>

      <hr>

      <!-- FAVOURITES BUTTON -->
      <?php if ($favouritesEnabled): ?>
        <?php if (isset($_SESSION['user_id'])): ?>
          <form method="post" action="http://localhost/DubaiEstateAgency/PHP/toggleFavourite.php" class="mb-3">
            <input type="hidden" name="property_id" value="<?= (int)$property['id'] ?>">

            <?php if ($isFavourite): ?>
              <button type="submit" class="btn btn-outline-danger w-100">
                Remove from favourites
              </button>
            <?php else: ?>
              <button type="submit" class="btn btn-outline-primary w-100">
                Add to favourites
              </button>
            <?php endif; ?>
          </form>
        <?php else: ?>
          <div class="alert alert-info">
            <a href="login.html" class="alert-link">Login</a> to add this property to your favourites.
          </div>
        <?php endif; ?>
      <?php endif; ?>

      <a href="<?= (($property['type'] ?? '') === 'rent') ? 'to-rent.php' : 'for-sale.php' ?>"
         class="btn btn-outline-secondary mt-2">
        Back to listings
      </a>
    </div>

  </div>
</div>

<!-- FOOTER -->
<footer class="bg-light text-center py-4 mt-5 border-top">
  <div class="container">
    <small>© 2025 Keys to Dubai. All rights reserved.</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
