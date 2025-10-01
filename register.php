<?php
require 'config.php';

$data = json_decode(file_get_contents("php://input"), true);

$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');

if (!$name || !$email || !$password) {
    echo json_encode(["status"=>"error","msg"=>"All fields are required"]);
    exit;
}

// Check if email exists
$stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
$stmt->execute([$email]);
if ($stmt->rowCount() > 0) {
    echo json_encode(["status"=>"error","msg"=>"Email already registered"]);
    exit;
}

// Hash password
$hash = password_hash($password, PASSWORD_DEFAULT);

// Insert user
$stmt = $pdo->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
$stmt->execute([$name,$email,$hash]);

// Optional: log to MongoDB
$bulk = new MongoDB\Driver\BulkWrite;
$bulk->insert([
    "action"=>"register",
    "email"=>$email,
    "time"=>date("Y-m-d H:i:s")
]);
$manager->executeBulkWrite("userdb.logs",$bulk);

echo json_encode(["status"=>"success"]);
