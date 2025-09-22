<!-- Footer -->
<style>
  .footer {
    background-color: #222;
    color: #ddd;
    padding: 40px 20px;
    font-family: Arial, sans-serif;
  }
  .footer-container {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
  }
  .footer-column {
    flex: 1;
    min-width: 220px;
    margin: 10px;
  }
  .footer-column h3 {
    color: #fff;
    margin-bottom: 15px;
    font-size: 18px;
  }
  .footer-column ul {
    list-style: none;
    padding: 0;
  }
  .footer-column ul li {
    margin-bottom: 8px;
  }
  .footer-column ul li a {
    color: #ddd;
    text-decoration: none;
  }
  .footer-column ul li a:hover {
    color: #ff9800;
  }
  .footer-bottom {
    text-align: center;
    padding: 15px;
    margin-top: 20px;
    border-top: 1px solid #444;
    color: #aaa;
    font-size: 14px;
  }
</style>

<footer class="footer">
  <div class="footer-container">
    
    <!-- About -->
    <div class="footer-column">
      <h3>About MySite</h3>
      <p>
        A simple PHP project with clean design.  
        Learn and practice building modern web apps.
      </p>
    </div>

    <!-- Quick Links -->
    <div class="footer-column">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="/PHP/index.php">Home</a></li>
        <li><a href="/PHP/auth/register.php">Register</a></li>
        <li><a href="/PHP/auth/login.php">Login</a></li>
      </ul>
    </div>

    <!-- Contact -->
    <div class="footer-column">
      <h3>Contact</h3>
      <ul>
        <li>Email: <a href="mailto:info@mysite.com">info@mysite.com</a></li>
        <li>Phone: +254 700 123 456</li>
        <li>Location: Nairobi, Kenya</li>
      </ul>
    </div>

  </div>

  <div class="footer-bottom">
    &copy; <?php echo date("Y"); ?> MySite. All rights reserved.
  </div>
</footer>
