<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];
$userQuery = $conn->prepare("SELECT name, email, photo FROM users WHERE id = ?");
$userQuery->bind_param("i", $user_id);
$userQuery->execute();
$userResult = $userQuery->get_result();
$user = $userResult->fetch_assoc();
$photoPath = (!empty($user['photo']) && $user['photo'] !== 'default.jpg') ? $user['photo'] : 'default.jpg';

$propsQuery = $conn->prepare("
  SELECT p.id, p.title, p.location, r.rent_amount, r.payment_status, r.due_date
  FROM rentals r
  JOIN properties p ON r.property_id = p.id
  WHERE r.user_id = ?
");
$propsQuery->bind_param("i", $user_id);
$propsQuery->execute();
$propsResult = $propsQuery->get_result();
$totalRented = $propsResult->num_rows;

$totalDue = 0;
$totalOutstanding = 0;
$propsResult->data_seek(0);
while ($row = $propsResult->fetch_assoc()) {
  $totalDue += $row['rent_amount'];
  if (strtolower($row['payment_status']) !== 'paid') {
    $totalOutstanding += $row['rent_amount'];
  }
}
$propsResult->data_seek(0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SkyLink - Dashboard</title>
  <link rel="icon" href="logo.jpg" type="image/jpeg" />
  <style>
    :root {
      --primary: #00695c;
      --light: #e0f2f1;
      --text-dark: #00332e;
      --text-light: #ffffff;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, sans-serif;
      background-color: var(--light);
      color: var(--text-dark);
      min-height: 100vh;
      display: flex;
      flex-direction: row;
    }

    .sidebar {
      background: var(--primary);
      width: 220px;
      min-height: 100vh;
      padding: 1rem 0;
      position: fixed;
      left: 0;
      top: 0;
      bottom: 0;
      z-index: 100;
      transition: width 0.3s ease;
      overflow-x: hidden;
    }

    .sidebar.collapsed {
      width: 70px;
    }

    .sidebar h2 {
      color: white;
      text-align: center;
      margin-bottom: 2rem;
    }

    .sidebar a {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      color: white;
      text-decoration: none;
      padding: 0.6rem 1rem;
      font-weight: bold;
      transition: background 0.2s ease;
      white-space: nowrap;
    }

    .sidebar a:hover {
      background: rgba(255, 255, 255, 0.1);
    }

    .sidebar a span {
      display: inline;
      transition: opacity 0.3s ease;
    }

    .sidebar.collapsed a span {
      display: none;
    }

    .toggle-btn {
      background: none;
      border: none;
      color: white;
      font-size: 1.4rem;
      padding: 0.5rem 1rem;
      cursor: pointer;
      text-align: left;
      width: 100%;
      user-select: none;
    }

    .main-content {
      flex-grow: 1;
      margin-left: 220px;
      padding: 1.5rem 1rem 4rem;
      transition: margin-left 0.3s ease;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .sidebar.collapsed ~ .main-content {
      margin-left: 70px;
    }

    .header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      padding: 1rem 0;
    }

    .header .title {
      display: flex;
      align-items: center;
      gap: 1rem;
      font-size: 1.4rem;
      font-weight: 700;
    }

    .header .title img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
    }

    .summary-card, .extra-summary {
      background: #b2dfdb;
      padding: 1rem;
      border-radius: 10px;
      margin: 1rem 0;
      font-weight: bold;
      max-width: 100%;
      width: 100%;
    }
    .extra-summary {
      width: 100%;,
      background: #fff;
      border-left: 5px solid var(--primary);
    }

    .table-container {
      overflow-x: auto;
      margin-top: 1rem;
      border-radius: 8px;
      max-width: 100%;
      /* add a subtle shadow for scroll container */
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 12px;
      overflow: hidden;
      min-width: 600px;
    }

    thead {
      background-color: var(--primary);
      color: white;
      position: sticky;
      top: 0;
      z-index: 10;
    }

    th, td {
      padding: 0.9rem 1rem;
      text-align: left;
      border-bottom: 1px solid #dbeadf;
      white-space: nowrap;
    }

    tbody tr:hover {
      background-color: #f1fdfb;
    }

    .bottom-nav {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      background: var(--primary);
      display: flex;
      justify-content: space-around;
      padding: 0.6rem 0;
      border-top: 1px solid #004d40;
      z-index: 999;
    }

    .bottom-nav a {
      color: var(--text-light);
      text-decoration: none;
      font-weight: bold;
      text-align: center;
      font-size: 0.85rem;
      user-select: none;
    }

    @media (min-width: 769px) {
      .bottom-nav {
        display: none;
      }
    }

    /* MOBILE & TABLET ADJUSTMENTS */
    @media (max-width: 768px) {
      body {
        flex-direction: column;
      }

      .sidebar {
        display: none;
      }

      .main-content {
        margin-left: 0 !important;
        padding: 1rem 0.7rem 5rem;
        width: 100%;
      }

      .summary-card,
      .extra-summary {
        width: 100%;
        margin: 0.5rem 0;
      }

      .table-container {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        width: 100%;
      }

      table {
        min-width: 600px;
        width: 100%;
      }

      th, td {
        white-space: nowrap;
      }
    }
  </style>
</head>
<body>

  <div class="sidebar" id="sidebar">
    <button class="toggle-btn" onclick="toggleSidebar()">☰</button>
    <a href="dashboard.php">🏠 <span>Dashboard</span></a>
    <a href="my_properties.php">🏢 <span>Properties</span></a>
    <a href="payments.php">💳 <span>Payments</span></a>
    <a href="profile.php">👤 <span>Profile</span></a>
    <a href="logout.php">🚪 <span>Logout</span></a>
  </div>

  <main class="main-content">
    <div class="header">
      <div class="title">
        <img src="<?= htmlspecialchars($photoPath) ?>" alt="Profile Picture" />
        <span><?= htmlspecialchars($user['name']) ?>'s Dashboard</span>
      </div>
      <div class="greeting">Welcome back 👋</div>
    </div>

    <div class="summary-card">
      You have <strong><?= $totalRented ?></strong> rented <?= $totalRented === 1 ? "property" : "properties" ?>.
    </div>

    <div class="extra-summary">
      <p>Total Rent Due: <strong>KES <?= number_format($totalDue) ?></strong></p>
      <p>Outstanding Payments: <strong style="color: red;">KES <?= number_format($totalOutstanding) ?></strong></p>
    </div>
    
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>Title</th>
            <th>Location</th>
            <th>Rent (KES)</th>
            <th>Status</th>
            <th>Due Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($totalRented === 0): ?>
            <tr><td colspan="5" style="text-align:center;">No rented properties yet.</td></tr>
          <?php else: ?>
            <?php while ($row = $propsResult->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['location']) ?></td>
                <td><?= number_format($row['rent_amount']) ?></td>
                <td><?= htmlspecialchars($row['payment_status']) ?></td>
                <td><?= htmlspecialchars($row['due_date']) ?></td>
              </tr>
            <?php endwhile; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>

  <nav class="bottom-nav">
    <a href="dashboard.php">🏠<br>Dashboard</a>
    <a href="my_properties.php">🏢<br>Properties</a>
    <a href="payments.php">💳<br>Payments</a>
    <a href="profile.php">👤<br>Profile</a>
    <a href="logout.php">🚪<br>Logout</a>
  </nav>

  <script>
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      sidebar.classList.toggle('collapsed');
    }
  </script>

</body>
</html>
