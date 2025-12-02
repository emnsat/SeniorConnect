

<!DOCTYPE html>
<html>
<head>
    <title>Profile – SeniorConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "includes/header.php"; ?>

<div class="main-content">
    <h1>Your Profile</h1>

    <div class="profile-card">
        <img src="assets/img/avatar.png" class="profile-photo">
        
        <h2><?php echo $user['name']; ?></h2>
        <p>Email: <?php echo $user['email']; ?></p>
        <p>Age: <?php echo $user['age']; ?></p>

        <a href="edit-profile.php" class="btn">Edit Profile</a>
    </div>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>
<?php include 'footer.php'; ?>
