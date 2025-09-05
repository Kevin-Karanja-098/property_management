<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize inputs
    $title = trim($_POST['title']);
    $short_desc = trim($_POST['short_description']);
    $long_desc = trim($_POST['long_description']);
    $lat = filter_var($_POST['location_lat'], FILTER_VALIDATE_FLOAT);
    $lng = filter_var($_POST['location_lng'], FILTER_VALIDATE_FLOAT);

    if (!$title || !$lat || !$lng) {
        $message = "Please fill in required fields (Title, Latitude, Longitude).";
    } else if (empty($_FILES['main_image']['name'])) {
        $message = "Main image is required.";
    } else {
        // Upload main image
        $mainImage = $_FILES['main_image'];
        $mainImagePath = 'uploads/dwellings/' . uniqid() . '_' . basename($mainImage['name']);

        if (!move_uploaded_file($mainImage['tmp_name'], $mainImagePath)) {
            $message = "Failed to upload main image.";
        } else {
            // Insert dwelling
            $stmt = $conn->prepare("INSERT INTO dwellings (title, short_description, long_description, main_image, location_lat, location_lng) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssdd", $title, $short_desc, $long_desc, $mainImagePath, $lat, $lng);

            if ($stmt->execute()) {
                $dwelling_id = $stmt->insert_id;

                // Handle multiple additional images
                if (!empty($_FILES['additional_images']['name'][0])) {
                    $files = $_FILES['additional_images'];
                    $countFiles = count($files['name']);

                    for ($i = 0; $i < $countFiles; $i++) {
                        $tmpName = $files['tmp_name'][$i];
                        $fileName = 'uploads/dwellings/' . uniqid() . '_' . basename($files['name'][$i]);
                        if (move_uploaded_file($tmpName, $fileName)) {
                            $stmtImg = $conn->prepare("INSERT INTO dwelling_images (dwelling_id, image_path) VALUES (?, ?)");
                            $stmtImg->bind_param("is", $dwelling_id, $fileName);
                            $stmtImg->execute();
                            $stmtImg->close();
                        }
                    }
                }

                $message = "Dwelling uploaded successfully!";
            } else {
                $message = "Database error: " . $conn->error;
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Upload Dwelling</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 1rem; }
    label { display: block; margin-top: 1rem; }
    input[type="text"], textarea, input[type="number"] { width: 100%; padding: 0.5rem; }
    input[type="file"] { margin-top: 0.5rem; }
    button { margin-top: 1rem; padding: 0.7rem 1.5rem; background: #00695c; color: white; border: none; cursor: pointer; }
    .message { margin-top: 1rem; font-weight: bold; color: green; }
    .error { color: red; }
  </style>
</head>
<body>

  <h1>Add New Dwelling</h1>

  <?php if ($message): ?>
    <p class="<?= strpos($message, 'error') !== false ? 'error' : 'message' ?>"><?= htmlspecialchars($message) ?></p>
  <?php endif; ?>

  <form action="" method="POST" enctype="multipart/form-data">
    <label>Title*:
      <input type="text" name="title" required />
    </label>

    <label>Short Description:
      <textarea name="short_description" rows="2"></textarea>
    </label>

    <label>Long Description:
      <textarea name="long_description" rows="5"></textarea>
    </label>

    <label>Main Image*:
      <input type="file" name="main_image" accept="image/*" required />
    </label>

    <label>Additional Images (multiple):
      <input type="file" name="additional_images[]" accept="image/*" multiple />
    </label>

    <label>Location Latitude*:
      <input type="number" step="any" name="location_lat" required />
    </label>

    <label>Location Longitude*:
      <input type="number" step="any" name="location_lng" required />
    </label>

    <button type="submit">Upload Dwelling</button>
  </form>

</body>
</html>
