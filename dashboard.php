<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Dashboard</title></head>
<body style="font-family: Arial; background:#121212; color:white; text-align:center;">
  <h1>Welcome, <?= htmlspecialchars($_SESSION['username']); ?></h1>
  <a href="product.php" style="color:#2196F3;">Go to Products</a><br><br>
  <a href="logout.php" style="color:red;">Logout</a>
</body>
</html>
