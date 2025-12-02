<?php
require_once __DIR__ . '/../includes/config.php';
if(!isset($_SESSION['user'])) header('Location: /seniorconnect/index.php');

$name = trim($_POST['name'] ?? '');
$time = $_POST['time_of_day'] ?? '00:00:00';
$dose = trim($_POST['dose'] ?? '');
$notes = trim($_POST['notes'] ?? '');
$uid = $_SESSION['user']['id'];

if(!$name){ header('Location: /seniorconnect/meds.php?error=1'); exit; }

$stmt = $pdo->prepare("INSERT INTO medications (user_id,name,time_of_day,dose,notes) VALUES (:u,:n,:t,:d,:no)");
$stmt->execute([':u'=>$uid,':n'=>$name,':t'=>$time,':d'=>$dose,':no'=>$notes]);

header('Location: /seniorconnect/meds.php?added=1');
