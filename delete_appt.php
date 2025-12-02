<?php
require_once __DIR__ . '/../includes/config.php';
if(!isset($_SESSION['user'])) header('Location: /seniorconnect/index.php');

$id = (int)($_POST['id'] ?? 0);
$uid = $_SESSION['user']['id'];

$stmt = $pdo->prepare("DELETE FROM appointments WHERE id=:id AND user_id=:uid");
$stmt->execute([':id'=>$id,':uid'=>$uid]);
header('Location: /seniorconnect/appointments.php?deleted=1');
