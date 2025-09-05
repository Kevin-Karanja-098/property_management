<?php
include 'config.php';

$msg = '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $title = $_POST['title'];
  $description = $_POST['description'];
  $location = $_POST['location'];

  if ($_FILES['image']['name']) {
    $imageName = time() . '_' . basename($_FILES['image']['name']);
    $targetPath = 'uploads/' . $imageName;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
      $stmt = $conn->prepare("INSERT INTO properties (title, description, location, image) VALUES (?, ?, ?, ?)");
      $stmt->bind_param("ssss", $title, $description, $location, $imageName);
      $stmt->execute();
      $msg = "Property uploaded successfully!";
    } else {
      $msg = "Failed to upload image.";
    }
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Upload Property</title>
</head>
<body style="font-family: Arial; background: #002366; color: white; padding: 2rem;">
  <h2>Upload Property</h2>
  <?php if ($msg) echo "<p>$msg</p>"; ?>
  <form action="" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1rem; max-width: 400px;">
    <input type="text" name="title" placeholder="Property Title" required>
    <textarea name="description" placeholder="Description" required></textarea>
    <input type="text" name="location" placeholder="Location" required>
    <input type="file" name="image" required>
    <button type="submit" style="padding: 0.5rem; background: #004488; border: none; color: white;">Upload</button>
  </form>
</body>
</html>
