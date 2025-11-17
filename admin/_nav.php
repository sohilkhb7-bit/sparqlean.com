<?php
// admin/_nav.php
if (!admin_logged_in()) { header('Location: login.php'); exit; }
?>
<nav class="admin-nav">
  <a href="dashboard.php">Dashboard</a>
  <a href="blogs.php">Blogs</a>
  <a href="bookings.php">Bookings</a>
  <a href="change-password.php">Change Password</a>
  <a href="logout.php" class="float-right">Logout</a>
</nav>
