<?php
require_once 'includes/config.php';
if(!isset($_SESSION['user'])) header('Location: index.php');

$user_id = $_SESSION['user']['id'];

// get next 3 appointments, next meds
$ap = $pdo->prepare("SELECT * FROM appointments WHERE user_id=:uid AND appt_date >= NOW() ORDER BY appt_date ASC LIMIT 3");
$ap->execute([':uid'=>$user_id]);
$appts = $ap->fetchAll();

$med = $pdo->prepare("SELECT * FROM medications WHERE user_id=:uid ORDER BY time_of_day LIMIT 5");
$med->execute([':uid'=>$user_id]);
$meds = $med->fetchAll();

include 'includes/header.php';
?>
<div class="panel">
  <div class="kpi">
    <div>
      <h3>Dashboard</h3>
      <p class="small">Welcome back, <?=htmlspecialchars($_SESSION['user']['name']);?></p>
    </div>
    <a class="btn" href="meds.php">Manage Medications</a>
  </div>
</div>

<div class="dashboard-grid">
  <div class="panel card">
    <h4>Upcoming Appointments</h4>
    <ul class="list">
      <?php if(!$appts) echo '<li class="small">No upcoming appointments</li>';?>
      <?php foreach($appts as $a): ?>
        <li>
          <div>
            <strong><?=htmlspecialchars($a['title'])?></strong><br>
            <span class="small"><?=date('M d, Y H:i', strtotime($a['appt_date']))?> • <?=htmlspecialchars($a['location'])?></span>
          </div>
          <div class="small"><?=date('M d', strtotime($a['appt_date']))?></div>
        </li>
      <?php endforeach; ?>
    </ul>
    <a href="appointments.php" class="small">View all</a>
  </div>

  <div class="panel card">
    <h4>Medication Reminders</h4>
    <ul class="list">
      <?php if(!$meds) echo '<li class="small">You have no medications saved</li>';?>
      <?php foreach($meds as $m): ?>
        <li>
          <div>
            <strong><?=htmlspecialchars($m['name'])?></strong><br>
            <span class="small"><?=date('h:i A',strtotime($m['time_of_day']))?> • <?=htmlspecialchars($m['dose'])?></span>
          </div>
          <div class="small"><?=date('M d',strtotime($m['created_at']))?></div>
        </li>
      <?php endforeach; ?>
    </ul>
    <a href="meds.php" class="small">Manage</a>
  </div>

  <div class="panel card">
    <h4>Quick Actions</h4>
    <div style="display:flex;flex-direction:column;gap:8px">
      <a href="meds.php" class="btn">Add Medication</a>
      <a href="appointments.php" class="btn" style="background:linear-gradient(90deg,#00c6ff,#6b37ff)">Book Appointment</a>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>

