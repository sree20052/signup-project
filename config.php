<?php
// ------------------ MySQL Connection ------------------
try {
    $dsn = "mysql:host=localhost;dbname=userdb;charset=utf8mb4";
    $user = "root";      // XAMPP default user
    $pass = "";          // XAMPP default password is empty
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("MySQL Connection Failed: " . $e->getMessage());
}

// ------------------ Redis Connection ------------------
$redis = new Redis();
try {
    $redis->connect("127.0.0.1", 6379);  // Default Redis port
} catch (Exception $e) {
    die("Redis Connection Failed: " . $e->getMessage());
}

// ------------------ MongoDB Connection ------------------
try {
    $manager = new MongoDB\Driver\Manager("mongodb://localhost:27017"); 
    // Example: use 'userdb' database in Mongo if needed
} catch (Exception $e) {
    die("MongoDB Connection Failed: " . $e->getMessage());
}
