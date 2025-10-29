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
<title>Login | MyApp</title>
<style>
  * { box-sizing: border-box; font-family: 'Poppins', sans-serif; }
  body {
    margin: 0;
    background: linear-gradient(135deg, #141E30, #243B55);
    color: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
  }
  .container {
    background: rgba(255,255,255,0.08);
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.4);
    backdrop-filter: blur(10px);
    width: 100%;
    max-width: 400px;
    animation: fadeIn 0.8s ease;
  }
  h2 { text-align: center; color: #00C6FF; margin-bottom: 20px; }
  input {
    width: 100%; padding: 12px; margin: 10px 0;
    background: rgba(255,255,255,0.15);
    border: none; border-radius: 8px; color: white;
  }
  input:focus { background: rgba(255,255,255,0.25); outline: none; }
  button {
    width: 100%; padding: 12px;
    background: linear-gradient(135deg, #00C6FF, #0072FF);
    border: none; color: white; border-radius: 8px;
    cursor: pointer; transition: transform .2s;
  }
  button:hover { transform: scale(1.03); }
  .link { text-align: center; display: block; margin-top: 15px; color: #00C6FF; text-decoration: none; }
  .link:hover { color: #66D9FF; }
  .flash { color: #ff7777; text-align: center; margin-bottom: 10px; }
  @keyframes fadeIn {
    from {opacity: 0; transform: translateY(-20px);}
    to {opacity: 1; transform: translateY(0);}
  }
</style>
</head>
<body>
<div class="container">
  <h2>🔐 Login</h2>
  <?php if ($flash): ?><div class="flash"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
  <form action="authenticate.php" method="POST">
    <input type="text" name="username" placeholder="👤 Username or Email" required>
    <input type="password" name="password" placeholder="🔒 Password" required>
    <button type="submit">Login</button>
  </form>
  <a href="register.php" class="link">Don’t have an account? Register →</a>
</div>
</body>
</html>
