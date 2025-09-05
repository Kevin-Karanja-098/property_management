<!-- Just before your HTML starts -->
<?php
session_start();
include('config.php');

$user_id = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($query);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $photo = $user['photo']; // keep current if not changed
    if ($_FILES['photo']['name']) {
        $photo_name = time() . '_' . basename($_FILES['photo']['name']);
        $target = "uploads/" . $photo_name;
        move_uploaded_file($_FILES['photo']['tmp_name'], $target);
        $photo = $photo_name;
    }

    $update = "UPDATE users SET name='$name', email='$email', photo='$photo' WHERE id=$user_id";
    mysqli_query($conn, $update);
    
    // refresh user data after update
    $query = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
    $user = mysqli_fetch_assoc($query);
}

// ✅ FIX THE PATH HERE
$photoPath = (!empty($user['photo']) && $user['photo'] !== 'default.png') 
    ? 'uploads/' . $user['photo'] 
    : 'uploads/default.png';
?>


<!DOCTYPE html>
<html>
<head>
  <title>Profile</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(145deg, #ece9e6, #ffffff);
      padding: 40px;
    }

    .container {
      max-width: 800px;
      margin: auto;
    }

    .card {
      background: white;
      border-radius: 16px;
      padding: 30px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      margin-bottom: 20px;
      transition: all 0.3s ease-in-out;
    }

    .card h2 {
      margin-top: 0;
      color: #333;
    }

    .profile-pic {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid #ddd;
      margin-bottom: 20px;
    }

    .info-row {
      margin: 10px 0;
    }

    .info-label {
      font-weight: bold;
      color: #666;
    }

    .info-value {
      margin-left: 10px;
      color: #222;
    }

    .btn {
      padding: 10px 20px;
      border: none;
      border-radius: 10px;
      background: #4caf50;
      color: white;
      cursor: pointer;
      margin-top: 10px;
      transition: 0.3s;
    }

    .btn:hover {
      background: #45a049;
    }

    .hidden {
      display: none;
    }

    input[type="text"], input[type="email"], input[type="file"] {
      width: 100%;
      padding: 12px;
      margin-top: 10px;
      margin-bottom: 20px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 16px;
    }

    @media screen and (max-width: 600px) {
      .card {
        padding: 20px;
      }

      .profile-pic {
        width: 100px;
        height: 100px;
      }
    }
  </style>
</head>
<body>

<div class="container">
  
  <!-- Current Details -->
  <div class="card" id="profileCard">
    <h2>👤 Current Profile</h2>
    <img src="uploads/<?= htmlspecialchars($user['photo'] ?: 'default.png') ?>" class="profile-pic" alt="Profile Photo">
    <div class="info-row"><span class="info-label">Name:</span><span class="info-value"><?= htmlspecialchars($user['name']) ?></span></div>
    <div class="info-row"><span class="info-label">Email:</span><span class="info-value"><?= htmlspecialchars($user['email']) ?></span></div>
    <button class="btn" onclick="toggleEdit()">✏️ Edit Profile</button>
  </div>

  <!-- Edit Form -->
  <div class="card hidden" id="editCard">
    <h2>✍️ Update Profile</h2>
    <form method="POST" enctype="multipart/form-data">
      <label>Change Photo:</label>
      <input type="file" name="photo" accept="image/*">

      <label>Change Name:</label>
      <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

      <label>Change Email:</label>
      <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

      <button type="submit" class="btn">💾 Save Changes</button>
      <button type="button" class="btn" style="background: #f44336;" onclick="toggleEdit()">❌ Cancel</button>
    </form>
  </div>

</div>

<script>
function toggleEdit() {
  const editCard = document.getElementById('editCard');
  editCard.classList.toggle('hidden');
}
</script>

</body>
</html>
