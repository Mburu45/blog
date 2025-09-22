<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>User Dashboard</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f9f9f9;
      color: #333;
    }
    .dashboard {
      max-width: 900px;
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
    <p>This is your personal dashboard where you can explore features and manage your profile.</p>
  </div>

  <div class="cards">
    <div class="card">
      <h3>Profile</h3>
      <p>View and update your profile information.</p>
      <a href="profile.php" class="btn">View Profile</a>
    </div>
    <div class="card">
      <h3>Settings</h3>
      <p>Manage your account settings and preferences.</p>
      <a href="#" class="btn">Settings</a>
    </div>
    <div class="card">
      <h3>Support</h3>
      <p>Contact support or access help resources.</p>
      <a href="#" class="btn">Get Support</a>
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
