<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$username, $email, $password]);
    $_SESSION['flash'] = 'Registration successful! Please login.';
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | Production System</title>
<style>
  body {
    background: linear-gradient(135deg,#141E30,#243B55);
    color:white; font-family:'Poppins',sans-serif;
    display:flex; justify-content:center; align-items:center;
    height:100vh; margin:0;
  }
  .container {
    background: rgba(255,255,255,0.08);
    padding:40px;
    border-radius:15px;
    backdrop-filter:blur(10px);
    box-shadow:0 8px 20px rgba(0,0,0,0.4);
    width:100%; max-width:400px;
  }
  input {width:100%;padding:12px;margin:8px 0;background:rgba(255,255,255,0.15);border:none;border-radius:8px;color:white;}
  button {width:100%;padding:12px;margin-top:10px;background:linear-gradient(135deg,#00C6FF,#0072FF);border:none;color:white;border-radius:8px;cursor:pointer;}
  h2{text-align:center;color:#00C6FF;margin-bottom:20px;}
  a{color:#00C6FF;text-decoration:none;display:block;text-align:center;margin-top:10px;}
</style>
</head>
<body>
<div class="container">
  <h2>✨ Create Account</h2>
  <form method="POST">
    <input name="username" placeholder="👤 Username" required>
    <input name="email" type="email" placeholder="📧 Email" required>
    <input name="password" type="password" placeholder="🔒 Password" required>
    <button type="submit">Register</button>
  </form>
  <a href="index.php">← Back to Login</a>
</div>
</body>
</html>
