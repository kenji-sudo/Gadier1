<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
    $_SESSION['flash'] = 'Please login first.';
    header('Location: index.php');
    exit;
}

// Handle add product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $stmt = $pdo->prepare("INSERT INTO products (Name, Category, Supplier, Price, Stock, Description, Created_at)
                           VALUES (:n, :c, :s, :p, :st, :d, NOW())");
    $stmt->execute([
        'n' => $_POST['product_name'],
        'c' => $_POST['category'],
        's' => $_POST['supplier'],
        'p' => $_POST['price'],
        'st' => $_POST['stock'],
        'd' => $_POST['description']
    ]);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$products = $pdo->query("SELECT * FROM products ORDER BY Created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>📦 Product Dashboard</title>
<style>
  body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#141E30,#243B55);color:white;padding:30px;}
  h1{text-align:center;color:#00C6FF;}
  .form-container{background:rgba(255,255,255,0.08);padding:30px;border-radius:15px;max-width:800px;margin:20px auto;}
  input,select,textarea{width:100%;padding:10px;margin:8px 0;border:none;border-radius:8px;background:rgba(255,255,255,0.12);color:white;}
  .btn{width:100%;padding:12px;background:linear-gradient(135deg,#00C6FF,#0072FF);border:none;color:white;border-radius:8px;margin-top:10px;}
  table{width:100%;max-width:1000px;margin:20px auto;border-collapse:collapse;background:rgba(255,255,255,0.08);border-radius:12px;overflow:hidden;}
  th,td{padding:12px;border-bottom:1px solid rgba(255,255,255,0.1);}
  th{background:rgba(0,198,255,0.2);}
  tr:hover{background:rgba(255,255,255,0.05);}
  .logout{text-align:center;margin:20px;}
  a{color:#00C6FF;text-decoration:none;}
</style>
</head>
<body>
<h1>📦 Product Management</h1>
<div class="form-container">
<form method="POST">
  <input name="product_name" placeholder="Product Name" required>
  <select name="category" required>
    <option value="">Select Category</option>
    <option>Electronics</option><option>Clothing</option><option>Books</option><option>Sports</option>
  </select>
  <input name="price" type="number" placeholder="Price (₱)" step="0.01" required>
  <input name="stock" type="number" placeholder="Stock" required>
  <input name="supplier" placeholder="Supplier" required>
  <textarea name="description" placeholder="Description" required></textarea>
  <button class="btn" name="add_product">➕ Add Product</button>
</form>
</div>

<table>
  <tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Supplier</th><th>Description</th><th>Created</th></tr>
  <?php if($products): foreach($products as $p): ?>
    <tr>
      <td><?= $p['ID'] ?></td><td><?= htmlspecialchars($p['Name']) ?></td>
      <td><?= htmlspecialchars($p['Category']) ?></td>
      <td>₱<?= number_format($p['Price'],2) ?></td>
      <td><?= $p['Stock'] ?></td><td><?= htmlspecialchars($p['Supplier']) ?></td>
      <td><?= htmlspecialchars($p['Description']) ?></td><td><?= $p['Created_at'] ?></td>
    </tr>
  <?php endforeach; else: ?>
    <tr><td colspan="8" style="text-align:center;">No products found.</td></tr>
  <?php endif; ?>
</table>

<div class="logout"><a href="logout.php">🚪 Logout</a></div>
</body>
</html>
