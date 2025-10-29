<?php
require 'config.php';
if (isset($_SESSION['user_id'])) {
    header('Location: product.php');
    exit;
}
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | Production System</title>
<style>
  * {box-sizing: border-box; font-family: 'Poppins', sans-serif;}
  body {
    background: linear-gradient(135deg, #141E30, #243B55);
    display: flex; justify-content: center; align-items: center;
    height: 100vh; color: white; margin: 0;
  }
  .container {
    background: rgba(255,255,255,0.08);
    padding: 40px;
    border-radius: 15px;
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.4);
    width: 100%; max-width: 400px;
  }
  h2 { text-align: center; color: #00C6FF; margin-bottom: 20px; }
  input {
    width: 100%; padding: 12px; margin: 8px 0;
    background: rgba(255,255,255,0.15); border: none; border-radius: 8px; color: white;
  }
  button {
    width: 100%; padding: 12px; background: linear-gradient(135deg,#00C6FF,#0072FF);
    border: none; color: white; border-radius: 8px; cursor: pointer; margin-top: 10px;
  }
  .link {text-align:center;display:block;margin-top:10px;color:#00C6FF;text-decoration:none;}
</style>
</head>
<body>
<div class="container">
  <h2>🔐 Login</h2>
  <?php if ($flash): ?><p style="color:red;text-align:center;"><?= htmlspecialchars($flash) ?></p><?php endif; ?>
  <form method="POST" action="authenticate.php">
    <input type="text" name="username" placeholder="👤 Username or Email" required>
    <input type="password" name="password" placeholder="🔒 Password" required>
    <button type="submit">Login</button>
  </form>
  <a href="register.php" class="link">Don't have an account? Register</a>
</div>
</body>
</html>
