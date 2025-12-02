<?php
require_once __DIR__ . '/../includes/config.php';
if(!isset($_SESSION['user'])) header('Location: /seniorconnect/index.php');

$title = trim($_POST['title'] ?? '');
$appt_date = trim($_POST['appt_date'] ?? '');
$location = trim($_POST['location'] ?? '');
$notes = trim($_POST['notes'] ?? '');
$uid = $_SESSION['user']['id'];

if(!$title || !$appt_date){ header('Location: /seniorconnect/appointments.php?error=1'); exit; }

$stmt = $pdo->prepare("INSERT INTO appointments (user_id,title,appt_date,location,notes) VALUES (:u,:t,:d,:l,:n)");
$stmt->execute([':u'=>$uid,':t'=>$title,':d'=>$appt_date,':l'=>$location,':n'=>$notes]);

header('Location: /seniorconnect/appointments.php?added=1');
