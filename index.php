<?php
include('layouts/navbar.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Blog</title>
  <style>
    /* Global Styles */
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f8fafc;
      color: #333;
    }
    a { text-decoration: none; color: inherit; }

    /* Hero Section */
    .hero {
      text-align: center;
      padding: 80px 20px;
      background: linear-gradient(to right, #2563eb, #4f46e5);
      color: white;
    }
    .hero h1 {
      font-size: 3rem;
      margin-bottom: 20px;
    }
    .hero p {
      font-size: 1.2rem;
      max-width: 650px;
      margin: 0 auto;
      line-height: 1.6;
    }

    /* Blog Grid */
    .posts {
      max-width: 1100px;
      margin: 60px auto;
      padding: 0 20px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 28px;
    }
    .post {
      background: white;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      transition: transform 0.25s, box-shadow 0.25s;
    }
    .post:hover {
      transform: translateY(-6px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .post img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
    .post-content {
      padding: 20px;
    }
    .post-content h3 {
      margin: 0 0 10px;
      font-size: 1.3rem;
      color: #1f2937;
    }
    .post-content p {
      font-size: 0.95rem;
      color: #555;
      margin-bottom: 15px;
      line-height: 1.5;
    }
    .post-meta {
      font-size: 0.85rem;
      color: #777;
      display: flex;
      justify-content: space-between;
    }

  </style>
</head>
<body>

  <!-- Hero -->
  <section class="hero">
    <h1>Welcome to My Blog</h1>
    <p>Explore inspiring stories, practical guides, and expert insights on tech, productivity, and lifestyle.</p>
  </section>

  <!-- Blog Posts -->
  <section class="posts">
    <div class="post">
      <img src="https://source.unsplash.com/600x400/?technology" alt="Blog 1">
      <div class="post-content">
        <h3>The Future of Technology in 2025</h3>
        <p>Discover the latest trends shaping the world of AI, blockchain, and digital innovation.</p>
        <div class="post-meta">
          <span>By John Smith</span>
          <span>Sep 5, 2025</span>
        </div>
      </div>
    </div>

    <div class="post">
      <img src="https://source.unsplash.com/600x400/?productivity" alt="Blog 2">
      <div class="post-content">
        <h3>5 Tips to Stay Productive Working Remotely</h3>
        <p>Learn how to manage your time effectively and avoid distractions while working from home.</p>
        <div class="post-meta">
          <span>By Jane Doe</span>
          <span>Sep 2, 2025</span>
        </div>
      </div>
    </div>

    <div class="post">
      <img src="https://source.unsplash.com/600x400/?mindfulness" alt="Blog 3">
      <div class="post-content">
        <h3>Mindfulness: A Guide to Living in the Moment</h3>
        <p>Simple practices to help you reduce stress and find balance in everyday life.</p>
        <div class="post-meta">
          <span>By Emily Green</span>
          <span>Aug 29, 2025</span>
        </div>
      </div>
    </div>
  </section>
</body>
</html>
<?php
include('layouts/footer.php');
?>
