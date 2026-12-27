<?php
session_start();
if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit(); }
require_once __DIR__ . "/../model/clubModel.php";
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8"); }
$profile_image = getProfileImage((int)$_SESSION["user_id"]);
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ClubSphere — Settings</title><link rel="stylesheet" href="../assets/style.css"></head>
<body class="management-body">
<aside class="sidebar">
  <div class="sidebar-brand"><img src="../assets/images/aesc-logo.png" alt="AESC logo"><div>ClubSphere</div></div>
  <div class="admin-label"><span class="admin-avatar"><img src="../assets/images/admin-icon.svg" alt=""></span><span><?php echo h($_SESSION["username"]); ?></span></div>
  <nav class="dashboard-nav" aria-label="Admin navigation">
    <a href="dashboard.php">Dashboard</a>
    <a href="members.php" >Members List</a>
    <a href="events.php" >Event Management</a>
    <a href="recruitment.php">Recruitment</a>
    <a href="fund.php" >Fund</a>
    <a href="inventory.php" >Inventory</a>
    <a href="settings.php" class="active">Settings</a>
  </nav>
  <a class="logout-link" href="../controller/clubController.php?action=logout">Logout</a>
</aside>
<main class="management-main"><section class="management-panel">
<div class="management-heading"><h1>Settings</h1><a class="back-link" href="dashboard.php">Back to Dashboard</a></div>
<?php
if (isset($_SESSION["errors"])) { foreach ($_SESSION["errors"] as $error) echo "<p class='form-feedback error'>" . h($error) . "</p>"; unset($_SESSION["errors"]); }
if (isset($_SESSION["success"])) { echo "<p class='form-feedback success'>" . h($_SESSION["success"]) . "</p>"; unset($_SESSION["success"]); }
?>
<div class="settings-grid">
<section class="settings-card profile-picture-card"><h2>Profile picture</h2><div class="profile-preview"><?php if($profile_image && is_file(__DIR__ . "/../assets/uploads/" . basename($profile_image))){ ?><img src="../assets/uploads/<?php echo h(basename($profile_image)); ?>" alt="Current profile picture"><?php } else { ?><span><?php echo h(strtoupper(substr($_SESSION["username"],0,1))); ?></span><?php } ?></div><p>Use a JPG, PNG or WEBP image (maximum 3 MB).</p><form class="settings-form" action="../controller/clubController.php?action=settings" method="POST" enctype="multipart/form-data"><input type="hidden" name="settings_action" value="profile_image"><label>Choose picture<input type="file" name="profile_image" accept="image/jpeg,image/png,image/webp" required></label><button type="submit" class="confirm-button">Upload picture</button></form></section>
<section class="settings-card"><h2>Change Username</h2>
<form class="settings-form" action="../controller/clubController.php?action=settings" method="POST">
<input type="hidden" name="settings_action" value="username">
<label>New username<input type="text" name="username" value="<?php echo h($_SESSION["username"]); ?>" minlength="3" required></label>
<button type="submit" class="confirm-button">Update Username</button>
</form></section>
<section class="settings-card"><h2>Reset Password</h2>
<form class="settings-form" action="../controller/clubController.php?action=settings" method="POST">
<input type="hidden" name="settings_action" value="password">
<label>Current password<input type="password" name="current_password" autocomplete="current-password" required></label>
<label>New password<input type="password" name="new_password" minlength="8" autocomplete="new-password" required></label>
<label>Confirm new password<input type="password" name="confirm_password" minlength="8" autocomplete="new-password" required></label>
<button type="submit" class="confirm-button">Reset Password</button>
</form></section>
</div></section></main></body></html>
