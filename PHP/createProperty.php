<?php
session_start();

require_once __DIR__ . '/connect/connectUserEstateAgency.php';

// Require login to publish
if (!isset($_SESSION['user_id'])) {
    header("Location: http://localhost/DubaiEstateAgency/html/login.html");
    exit;
}

$user_id = $_SESSION['user_id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title       = trim($_POST['title'] ?? '');
    $type        = $_POST['type'] ?? 'sale';
    $location    = trim($_POST['location'] ?? '');
    $price       = trim($_POST['price'] ?? '');
    $bedrooms    = trim($_POST['bedrooms'] ?? '');
    $bathrooms   = trim($_POST['bathrooms'] ?? '');
    $area        = trim($_POST['area'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Basic validation
    if ($title === '')            $errors[] = "Title is required.";
    if (!in_array($type, ['sale', 'rent'], true)) $errors[] = "Invalid listing type.";
    if ($location === '')         $errors[] = "Location is required.";
    if (!is_numeric($price) || $price <= 0) $errors[] = "Price must be a positive number.";

    if ($bedrooms !== '' && !ctype_digit($bedrooms))   $errors[] = "Bedrooms must be an integer.";
    if ($bathrooms !== '' && !ctype_digit($bathrooms)) $errors[] = "Bathrooms must be an integer.";
    if ($area !== '' && !ctype_digit($area))           $errors[] = "Area must be an integer.";

    // Handle image uploads
    $mainImagePath    = null;   // first valid image = main_image in properties
    $extraImagePaths  = [];     // additional images go into property_images table

    if (!empty($_FILES['images']['name']) && is_array($_FILES['images']['name'])) {
        $uploadDir = __DIR__ . '/../html/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        // Loop through each uploaded file
        foreach ($_FILES['images']['name'] as $index => $origName) {
            if (!$_FILES['images']['size'][$index]) {
                continue; // skip empty
            }

            $tmpName = $_FILES['images']['tmp_name'][$index];
            $error   = $_FILES['images']['error'][$index];

            if ($error !== UPLOAD_ERR_OK) {
                $errors[] = "Error uploading image: " . $origName;
                continue;
            }

            $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed, true)) {
                $errors[] = "File type not allowed for: " . htmlspecialchars($origName);
                continue;
            }

            $newName = 'prop_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            $dest    = $uploadDir . $newName;

            if (!move_uploaded_file($tmpName, $dest)) {
                $errors[] = "Failed to upload image: " . htmlspecialchars($origName);
                continue;
            }

            $relativePath = 'uploads/' . $newName; // from html folder

            // First successful image becomes main image
            if ($mainImagePath === null) {
                $mainImagePath = $relativePath;
            } else {
                $extraImagePaths[] = $relativePath;
            }
        }
    }

    if (!$errors) {
        // Insert into properties table
        $stmt = $conn->prepare("
            INSERT INTO properties
                (title, type, location, price, bedrooms, bathrooms, area, description, main_image, listed_by)
            VALUES
                (:title, :type, :location, :price, :bedrooms, :bathrooms, :area, :description, :main_image, :listed_by)
        ");

        $stmt->execute([
            ':title'       => $title,
            ':type'        => $type,
            ':location'    => $location,
            ':price'       => $price,
            ':bedrooms'    => $bedrooms !== '' ? $bedrooms : null,
            ':bathrooms'   => $bathrooms !== '' ? $bathrooms : null,
            ':area'        => $area !== '' ? $area : null,
            ':description' => $description,
            ':main_image'  => $mainImagePath,
            ':listed_by'   => $user_id,
        ]);

        $propertyId = $conn->lastInsertId();

        // Save extra images into property_images table
        if (!empty($extraImagePaths)) {
            $stmtImg = $conn->prepare("
                INSERT INTO property_images (property_id, image_path)
                VALUES (:property_id, :image_path)
            ");

            foreach ($extraImagePaths as $imgPath) {
                $stmtImg->execute([
                    ':property_id' => $propertyId,
                    ':image_path'  => $imgPath,
                ]);
            }
        }

        // Redirect to your For Sale page (still static for now)
        header("Location: http://localhost/DubaiEstateAgency/html/for-sale.html");
        exit;
    }

} else {
    $errors[] = "Invalid request method.";
}

// If we reach here, show errors
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Publish Listing Error</title>
</head>
<body>
  <h1>Publish listing error</h1>
  <ul>
    <?php foreach ($errors as $err): ?>
      <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
    <?php endforeach; ?>
  </ul>
  <p><a href="http://localhost/DubaiEstateAgency/html/publishListings.html">Back to Publish Listings</a></p>
</body>
</html>
