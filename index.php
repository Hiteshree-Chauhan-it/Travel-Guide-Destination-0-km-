<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Destination 0 km</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Dancing+Script&family=Handlee&family=Luckiest+Guy&family=Poppins&display=swap"
    rel="stylesheet"
  />
</head>
<body>
  <div class="navbar">
    <div class="navleft">Destination 0 km</div>
    <div class="hamburger" id="hamburger">☰</div>
    <div class="navright" id="nav-menu">
      <ul>
        <li><a href="aboutus.html">About Us</a></li>
        <li><a href="contactus.html">Contact Us</a></li>
        <li><a href="faq.html">Faq</a></li>

        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['user_name']); ?>)</a></li>
        <?php else: ?>
            <li><a href="login.html">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>

  <div class="content-wrapper">
    <div class="content">
      <div class="First">Never Stop</div>
      <div class="Second">Exploring the world</div>
      <div class="Enter">
        <p>Click for exploring amazing adventures</p>

        <!-- ✅ Redirects to PROTECTED main.php -->
        <button onclick="window.location.href='main.php'">
            Show Adventures
        </button>

      </div>
    </div>
  </div>

  <script src="index.js"></script>
</body>
</html>
