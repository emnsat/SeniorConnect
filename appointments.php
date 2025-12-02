<?php
require_once 'includes/config.php';
if(!isset($_SESSION['user'])) header('Location: index.php');
$uid = $_SESSION['user']['id'];

$stmt = $pdo->prepare("SELECT * FROM appointments WHERE user_id=:uid ORDER BY appt_date DESC");
$stmt->execute([':uid'=>$uid]);
$appts = $stmt->fetchAll();

include 'includes/header.php';
?>
<div class="panel">
  <div style="display:flex;justify-content:space-between;align-items:center">
    <h3>Appointments</h3>
    <button class="btn" id="showAddAppt">+ Book</button>
  </div>
  <div id="addApptForm" style="margin-top:12px;display:none">
    <form method="post" action="/seniorconnect/actions/add_appt.php">
      <div class="form-row" style="margin-bottom:8px">
        <input class="input" name="title" placeholder="Title" required>
        <input class="input" type="datetime-local" name="appt_date" required>
      </div>
      <div class="form-row" style="margin-bottom:8px">
        <input class="input" name="location" placeholder="Location">
      </div>
      <div><textarea class="input" name="notes" placeholder="Notes"></textarea></div>
      <div style="margin-top:8px"><button class="btn">Save</button></div>
    </form>
  </div>
</div>

<div class="panel">
  <ul class="list">
    <?php if(!$appts) echo '<li class="small">No appointments yet</li>'; ?>
    <?php foreach($appts as $a): ?>
      <li>
        <div>
          <strong><?=htmlspecialchars($a['title'])?></strong><br>
          <span class="small"><?=date('M d, Y h:i A', strtotime($a['appt_date']))?> • <?=htmlspecialchars($a['location'])?></span>
        </div>
        <div>
          <form method="post" action="/seniorconnect/actions/delete_appt.php" style="display:inline">
            <input type="hidden" name="id" value="<?=$a['id']?>">
            <button class="btn" style="background:#ff6b6b;border:none;padding:6px 10px;border-radius:8px">Delete</button>
          </form>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</div>

<script>
document.getElementById('showAddAppt').addEventListener('click', function(){
  document.getElementById('addApptForm').style.display =
    document.getElementById('addApptForm').style.display === 'none' ? 'block' : 'none';
});
</script>

<?php include 'includes/footer.php'; ?>


