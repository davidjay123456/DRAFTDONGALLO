<?php
// admin_dashboard.php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Check if admin is logged in
if (empty($_SESSION['auth']) || ($_SESSION['auth']['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}

// Get admin info
$admin = $_SESSION['auth']['user'];
$admin_name = htmlspecialchars($admin['name'] ?? 'Admin');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="dashboard-container">
    <header class="dashboard-header">
      <h1>Welcome, <?= $admin_name ?> 👋</h1>
      <a href="logout.php" class="logout-btn">Logout</a>
    </header>

    <main class="dashboard-main">
      <section class="card">
        <h2>Dashboard Overview</h2>
        <p>This is your admin dashboard. You can manage tenants, rooms, and contracts here.</p>
      </section>

      <section class="card">
        <h2>Quick Links</h2>
        <div class="links">
          <a href="rooms.php" class="btn">Manage Rooms</a>
          <a href="tenants.php" class="btn">Manage Tenants</a>
          <a href="contracts.php" class="btn">Manage Contracts</a>
          <a href="payments.php" class="btn">Manage Payments</a>
        </div>
      </section>
    </main>

    <footer class="dashboard-footer">
      <p>Dongallo Rental Admin Panel © <?= date("Y") ?></p>
    </footer>
  </div>
</body>
</html>
