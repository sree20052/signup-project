<?php
require 'config.php';
$data = json_decode(file_get_contents("php://input"), true);

$token = $data['token'] ?? '';
$userId = $redis->get("session:$token");
if (!$userId) {
    echo json_encode(["status"=>"error","msg"=>"Session expired"]);
    exit;
}

// Fetch profile
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $stmt = $pdo->prepare("SELECT name,email,age,dob,contact FROM users WHERE id=?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode(["status"=>"success","data"=>$user]);
}

// Update profile
if ($_SERVER['REQUEST_METHOD']==='PUT'){
    $name = $data['name'] ?? '';
    $email = $data['email'] ?? '';
    $age = $data['age'] ?? null;
    $dob = $data['dob'] ?? null;
    $contact = $data['contact'] ?? '';

    $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, age=?, dob=?, contact=? WHERE id=?");
    $stmt->execute([$name,$email,$age,$dob,$contact,$userId]);

    // Optional: log profile update in MongoDB
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->insert([
        "action"=>"update_profile",
        "user_id"=>$userId,
        "time"=>date("Y-m-d H:i:s")
    ]);
    $manager->executeBulkWrite("userdb.logs",$bulk);

    echo json_encode(["status"=>"success","msg"=>"Profile updated"]);
}
