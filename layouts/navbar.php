<!-- navbar.php -->
<?php
// session_start();
?>
<style>
    nav {
        background-color: #333;
        padding: 10px 20px;
    }
    nav ul {
        list-style-type: none;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: flex-end;
    }
    nav ul li {
        margin-left: 20px;
    }
    nav ul li a {
        text-decoration: none;
        color: white;
        font-weight: bold;
    }
    nav ul li a:hover {
        color: #ff9800;
    }
    .navbar-brand {
        color: white !important;
        font-weight: bold;
        margin-right: auto;
    }
</style>
<nav>
    <ul>
        <li><a href="/PHP/index.php" class="navbar-brand">MyBlog</a></li>
        <li><a href="/PHP/index.php">Home</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="/PHP/users/dashboard.php">Dashboard</a></li>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <li><a href="/PHP/admins/adminsdashboard.php">Admin Panel</a></li>
            <?php endif; ?>
            <li><a href="/PHP/auth/logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
        <?php else: ?>
            <li><a href="/PHP/auth/register.php">Register</a></li>
            <li><a href="/PHP/auth/login.php">Login</a></li>
        <?php endif; ?>
    </ul>
</nav>
