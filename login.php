<?php
session_start();
require 'config.php';

// Handle login logic
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT id, name, password, photo FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $name, $hashedPassword, $photo);
        $stmt->fetch();

        if (password_verify($password, $hashedPassword)) {
            $_SESSION["user_id"] = $id;
            $_SESSION["name"] = $name;
            $_SESSION["photo"] = $photo;
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "❌ Wrong password";
        }
    } else {
        $error = "❌ User not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SkyLink Property Management - Login</title>
  <link rel="icon" href="logo.jpg" type="image/jpeg">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background: #e0f2f1;
    }

    .header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: #00695c;
      color: white;
      padding: 10px 20px;
    }

    .header img {
      height: 40px;
    }

    .header .title {
      font-size: 20px;
      font-weight: bold;
      margin-left: 10px;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      margin-left: 15px;
      font-weight: bold;
    }

    .form-container {
      max-width: 400px;
      margin: 40px auto;
      background: #ffffff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
    }

    .form-container h2 {
      text-align: center;
      color: #004d40;
    }

    .form-container input {
      padding: 10px;
      margin-top: 10px;
      width: 100%;
      box-sizing: border-box;
    }

    .form-container button {
      padding: 10px;
      margin-top: 15px;
      background: #00796b;
      color: white;
      border: none;
      width: 100%;
      font-weight: bold;
      border-radius: 5px;
    }

    .form-container p {
      text-align: center;
      margin-top: 15px;
    }

    .form-container a {
      color: #00796b;
      font-weight: bold;
    }

    .error {
      color: red;
      text-align: center;
      font-weight: bold;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <div class="header">
    <div style="display: flex; align-items: center;">
      <img src="logo.jpg" alt="App Logo">
      <span class="title">SkyLink Property</span>
    </div>
    
  </div>

  <!-- Login Form -->
  <div class="form-container">
    <h2>🔐 Login</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
      <p>Don't have an account? <a href="register.php">Register now</a></p>
    </form>
  </div>

</body>
</html>
