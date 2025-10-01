<?php
require 'config.php';

$data = json_decode(file_get_contents("php://input"), true);

$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');

if (!$email || !$password) {
    echo json_encode(["status"=>"error","msg"=>"All fields are required"]);
    exit;
}

// Fetch user
$stmt = $pdo->prepare("SELECT id,password FROM users WHERE email=?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($password,$user['password'])) {
    echo json_encode(["status"=>"error","msg"=>"Invalid credentials"]);
    exit;
}

// Create session token
$token = bin2hex(random_bytes(16));
$redis->set("session:$token",$user['id']);
$redis->expire("session:$token", 3600); // 1 hour

// Optional: log login in MongoDB
$bulk = new MongoDB\Driver\BulkWrite;
$bulk->insert([
    "action"=>"login",
    "email"=>$email,
    "time"=>date("Y-m-d H:i:s")
]);
$manager->executeBulkWrite("userdb.logs",$bulk);

echo json_encode(["status"=>"success","token"=>$token]);
