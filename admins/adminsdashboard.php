<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      color: #333;
    }
    .dashboard {
      max-width: 1200px;
      margin: 20px auto;
      padding: 20px;
    }
    .welcome {
      background: linear-gradient(to right, #4facfe, #00f2fe);
      color: #fff;
      padding: 20px;
      border-radius: 12px;
      text-align: center;
      margin-bottom: 30px;
    }
    .cards {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }
    .card {
      background: #fff;
      flex: 1;
      min-width: 250px;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      text-align: center;
    }
    .card h3 {
      margin-bottom: 10px;
      color: #4facfe;
    }
    .card p {
      margin-bottom: 15px;
    }
    .btn {
      display: inline-block;
      padding: 10px 20px;
      background: #4facfe;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      transition: 0.3s;
    }
    .btn:hover {
      background: #00c6ff;
    }
    .btn-secondary {
      background: #eee;
      color: #333;
    }
    .btn-secondary:hover {
      background: #ddd;
    }
  </style>
</head>
<body>

<?php include('../layouts/navbar.php'); ?>

<div class="dashboard">
  <div class="welcome">
    <h1>🎉 Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
    <p>You are logged in as an Administrator. Manage the system from here.</p>
  </div>

  <div class="cards">
    <div class="card">
      <h3>Dashboard Overview</h3>
      <p>View system statistics and recent activities.</p>
      <a href="#" class="btn">View Stats</a>
    </div>
    <div class="card">
      <h3>User Management</h3>
      <p>Manage user accounts, roles, and permissions.</p>
      <a href="#" class="btn">Manage Users</a>
    </div>
    <div class="card">
      <h3>System Settings</h3>
      <p>Configure application settings and preferences.</p>
      <a href="#" class="btn">Settings</a>
    </div>
    <div class="card">
      <h3>Reports</h3>
      <p>Generate and view reports on user activity.</p>
      <a href="#" class="btn">View Reports</a>
    </div>
  </div>

  <div style="text-align: center; margin-top: 30px;">
    <a href="../index.php" class="btn btn-secondary">Go to Homepage</a>
    <a href="../auth/logout.php" class="btn btn-secondary">Logout</a>
  </div>
</div>

<?php include('../layouts/footer.php'); ?>

</body>
</html>
