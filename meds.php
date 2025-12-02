<?php
require_once 'includes/config.php';
if(!isset($_SESSION['user'])) header('Location: index.php');
$user_id = $_SESSION['user']['id'];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // simple inline handling could be replaced by actions/add_med.php
}

$stmt = $pdo->prepare("SELECT * FROM medications WHERE user_id=:uid ORDER BY time_of_day");
$stmt->execute([':uid'=>$user_id]);
$meds = $stmt->fetchAll();

include 'includes/header.php';
?>
<div class="panel">
  <div style="display:flex;justify-content:space-between;align-items:center">
    <h3>Medications</h3>
    <button class="btn" id="showAddMed">+ Add Medication</button>
  </div>
  <div id="addMedForm" style="margin-top:12px;display:none">
    <form id="formMed" method="post" action="/seniorconnect/actions/add_med.php">
      <div class="form-row" style="margin-bottom:8px">
        <input class="input" name="name" placeholder="Medication name" required>
        <input class="input" type="time" name="time_of_day" required>
      </div>
      <div class="form-row" style="margin-bottom:8px">
        <input class="input" name="dose" placeholder="Dose (e.g. 1 tablet)">
      </div>
      <div><textarea class="input" name="notes" placeholder="Notes"></textarea></div>
      <div style="margin-top:8px"><button class="btn">Save</button></div>
    </form>
  </div>
</div>

<div class="panel">
  <ul class="list">
    <?php if(!$meds) echo '<li class="small">No medications yet</li>'; ?>
    <?php foreach($meds as $m): ?>
      <li>
        <div>
          <strong><?=htmlspecialchars($m['name'])?></strong><br>
          <span class="small"><?=date('h:i A',strtotime($m['time_of_day']))?> • <?=htmlspecialchars($m['dose'])?></span>
        </div>
        <div>
          <form method="post" action="/seniorconnect/actions/delete_med.php" style="display:inline">
            <input type="hidden" name="id" value="<?= $m['id'] ?>">
            <button class="btn btn-danger" style="background:#ff6b6b;border:none;padding:6px 10px;border-radius:8px">Delete</button>
          </form>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</div>

<script>
document.getElementById('showAddMed').addEventListener('click', function(){
  document.getElementById('addMedForm').style.display =
    document.getElementById('addMedForm').style.display === 'none' ? 'block' : 'none';
});
</script>

<?php include 'includes/footer.php'; ?>

