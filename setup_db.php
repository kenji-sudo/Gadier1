<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'Production';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
    $pdo->exec("USE `$dbname`;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );");

    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        ID INT AUTO_INCREMENT PRIMARY KEY,
        Name VARCHAR(150),
        Category VARCHAR(100),
        Supplier VARCHAR(100),
        Price DECIMAL(10,2),
        Stock INT,
        Description TEXT,
        Created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );");

    $hash = password_hash('password123', PASSWORD_DEFAULT);
    $pdo->exec("INSERT IGNORE INTO users (username, email, password)
                VALUES ('admin', 'admin@example.com', '$hash');");

    echo "<h2 style='color:green;'>✅ Database setup complete!</h2>";
    echo "<a href='index.php'>Go to Login Page</a>";
} catch (PDOException $e) {
    die("<p style='color:red;'>Error: " . $e->getMessage() . "</p>");
}
?>
