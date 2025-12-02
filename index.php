<?php
require_once 'includes/config.php';
if(isset($_SESSION['user'])) header('Location: dashboard.php');
?>
<?php include 'includes/header.php'; ?>
<div class="panel" style="max-width:480px;margin:20px auto">
  <h2>Welcome to SeniorConnect</h2>
  <p class="small">Login to manage reminders and appointments.</p>
  <form method="post" action="/seniorconnect/actions/login.php">
    <div style="margin:10px 0">
      <label class="small">Email</label><br>
      <input type="email" name="email" required class="input" />
    </div>
    <div style="margin:10px 0">
      <label class="small">Password</label><br>
      <input type="password" name="password" required class="input" />
    </div>
    <button class="btn">Login</button>
    <a href="/seniorconnect/register.php" style="margin-left:12px">Create account</a>
  </form>
</div>
<?php include 'includes/footer.php'; ?>


