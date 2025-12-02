<?php
// includes/header.php
require_once __DIR__ . '/config.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>SeniorConnect</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <!-- Google Fonts & FontAwesome -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="/seniorconnect/assets/css/style.css">
</head>
<body>
  <div class="app-container">
    <aside class="sidebar">
      <div class="brand">
        <img src="/seniorconnect/assets/img/logo.png" alt="logo" class="logo">
        <h1>SeniorConnect</h1>
      </div>
      <nav>
        <a href="/seniorconnect/dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
        <a href="/seniorconnect/meds.php"><i class="fa fa-pills"></i> Medications</a>
        <a href="/seniorconnect/appointments.php"><i class="fa fa-calendar-check"></i> Appointments</a>
        <a href="/seniorconnect/profile.php"><i class="fa fa-user"></i> Profile</a>
        <a href="/seniorconnect/actions/logout.php" class="logout-btn">Logout</a>
      </nav>
    </aside>
    <main class="main-content">
      <header class="topbar">
        <div class="search">
          <input type="search" placeholder="Search...">
        </div>
        <div class="top-actions">
          <?php if(isset($_SESSION['user'])): ?>
            <span class="welcome">Hi, <?=htmlspecialchars($_SESSION['user']['name'])?></span>
          <?php endif; ?>
        </div>
      </header>
      <section class="content">
