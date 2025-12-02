<?php

require_once __DIR__ . '/../includes/config.php';

$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = :e LIMIT 1");
$stmt->execute([':e'=>$email]);
$user = $stmt->fetch();

if($user && password_verify($pass, $user['password'])){
    // store minimal user in session
    $_SESSION['user'] = ['id'=>$user['id'], 'name'=>$user['name'], 'email'=>$user['email']];
    header('Location: /seniorconnect/dashboard.php');
}else{
    header('Location: /seniorconnect/index.php?error=1');
}
