<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $national_id = $_POST['national_id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Handle optional image upload
    $photo = "default.jpg"; // Default image
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $targetDir = "uploads/";
        $filename = basename($_FILES["photo"]["name"]);
        $targetFile = $targetDir . uniqid() . "_" . $filename;
        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
            $photo = $targetFile;
        }
    }

    $stmt = $conn->prepare("INSERT INTO users (national_id, name, phone, email, password, photo) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $national_id, $name, $phone, $email, $password, $photo);

    if ($stmt->execute()) {
        header("Location: login.php?success=1");
        exit;
    } else {
        $error = "⚠️ Registration failed. Try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SkyLink Property Management - Register</title>
  <link rel="icon" href="logo.jpg" type="image/jpeg">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #f5f5f5, #e0f2f1);
      margin: 0;
      padding: 0;
    }

    .header {
      display: flex;
      align-items: center;
      padding: 15px 20px;
      background: #004d40;
      color: white;
    }

    .header img {
      height: 40px;
      margin-right: 10px;
    }

    .header h1 {
      font-size: 22px;
      margin: 0;
    }

    .form-box {
      max-width: 500px;
      background: white;
      margin: 50px auto;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    }

    .form-box h2 {
      text-align: center;
      color: #00796b;
      margin-bottom: 20px;
    }

    .form-box input[type="text"],
    .form-box input[type="email"],
    .form-box input[type="password"],
    .form-box input[type="file"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .form-box button {
      width: 100%;
      background: #00796b;
      color: white;
      border: none;
      padding: 12px;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
    }

    .form-box button:hover {
      background: #004d40;
    }

    .form-box p {
      text-align: center;
      margin-top: 15px;
    }

    .form-box a {
      color: #00796b;
      font-weight: bold;
    }

    .error {
      text-align: center;
      color: red;
      font-weight: bold;
    }
  </style>
</head>
<body>

  <!-- Header with logo and app name -->
  <div class="header">
    <img src="logo.jpg" alt="SkyLink Logo">
    <h1>SkyLink Property Management</h1>
  </div>

  <!-- Registration Form -->
  <div class="form-box">
    <h2>📝 Create an Account</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST" enctype="multipart/form-data">
      <input type="text" name="national_id" placeholder="National ID" required>
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="text" name="phone" placeholder="Phone Number" required>
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="password" name="password" placeholder="Create Password" required>
      <input type="file" name="photo" accept="image/*">
      <button type="submit">Register</button>
      <p>Already have an account? <a href="login.php">Login here</a></p>
    </form>
  </div>

</body>
</html>
