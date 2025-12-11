<?php

session_start();
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Profile - Reviewz</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<style>
  img{
    width: 20vw;
    height: 25vh;
    border: 1px solid black;
    

  }
  a{
    color: orange;
  }
  a:hover{
    color: white;
  }
</style>
<body>
  <header class="site-header">
    <a href="index.html" class="brand">
      <img  src="icon.png" alt="logo" class="logo">
      <h1>Reviewz</h1>
    </a>
    <nav class="nav">
      <a href="index.html">Home</a>
      <a href="allreviews.html">All Reviews</a>
      <a href="post.html">Post Review</a>
      <a href="search.html">Search</a>
      <?php if ($user): ?>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.html">Login</a>
        <a href="signup.html">Signup</a>
      <?php endif; ?>
    </nav>
  </header>

  <main class="container">
    <?php if ($user): ?>
      <div class="profile-box">
        <img src="profile.png" alt="profile" class="avatar">
        <h2><?php echo htmlspecialchars($user['username']); ?></h2>
        <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
        
      </div>
    <?php else: ?>
      <h2>Not logged in</h2>
      <p>Please <a href="login.html">login</a> or <a href="signup.html">create an account</a>.</p>
    <?php endif; ?>
  </main>

  <footer class="site-footer">
    <small>Reviewz</small>
  </footer>
</body>
</html>
