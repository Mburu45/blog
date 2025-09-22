<?php
require('../db.php');

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $role = trim($_POST["role"]);

    if(!empty($username) && !empty($email) && !empty($password)){
        // hash password
        $hashedpassword = password_hash($password, PASSWORD_DEFAULT);

        try{
            $sql = "INSERT INTO users (username, email, password, role)
                    VALUES (:username, :email, :password, :role)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(":username",$username);
            $stmt->bindParam(":email",$email);
            $stmt->bindParam(":password",$hashedpassword);
            $stmt->bindParam(":role",$role);

            if($stmt->execute()){
                header("Location: login.php?success=1");
                exit;
            } else {
                $error = "Registration failed.";
            }
        } catch(PDOException $e){
            $error = "An error occurred: " . $e->getMessage();
        }
    } else {
        $error = "All fields are required.";
    }
}
?>

<?php include('../layouts/navbar.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - MyBlog</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
        background-color: #f8f9fa;
    }
    .register-container {
        max-width: 500px;
        margin: 50px auto;
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        padding: 30px;
    }
    .form-title {
        color: #333;
        text-align: center;
        margin-bottom: 30px;
        font-weight: 600;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-label {
        display: block;
        margin-bottom: 5px;
        color: #555;
        font-weight: 500;
    }
    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
        transition: border-color 0.3s;
    }
    .form-control:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
    }
    .btn-register {
        width: 100%;
        background-color: #007bff;
        color: white;
        padding: 12px;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.3s;
    }
    .btn-register:hover {
        background-color: #0056b3;
    }
    .alert {
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
  </style>
</head>
<body>
    <div class="register-container">
        <h2 class="form-title">Create Account</h2>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="register.php" method="post">
            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" id="username" required class="form-control">
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" required class="form-control">
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" required class="form-control">
            </div>

            <div class="form-group">
                <label for="role" class="form-label">Role</label>
                <select name="role" id="role" class="form-control">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <button type="submit" class="btn-register">Register</button>
        </form>
    </div>
</body>
</html>

<?php include('../layouts/footer.php'); ?>
