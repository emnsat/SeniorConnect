<?php

require_once __DIR__ . '/../includes/config.php';

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';

if(!$name || !$email || !$pass){
    header('Location: /seniorconnect/register.php?error=1'); exit;
}

$hash = password_hash($pass, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (name,email,password) VALUES (:n,:e,:p)");
try{
    $stmt->execute([':n'=>$name,':e'=>$email,':p'=>$hash]);
    header('Location: /seniorconnect/index.php?registered=1');
}catch(PDOException $e){
    header('Location: /seniorconnect/register.php?error=1');
}
