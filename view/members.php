<?php
session_start();
if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit(); }
require_once __DIR__ . "/../model/clubModel.php";
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8"); }

$records = getMembers();
$edit_record = isset($_GET["edit"]) ? getMember((int)$_GET["edit"]) : null;
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ClubSphere — Members List</title><link rel="stylesheet" href="../assets/style.css"></head>
<body class="management-body">
<aside class="sidebar">
  <div class="sidebar-brand"><img src="../assets/images/aesc-logo.png" alt="AESC logo"><div>ClubSphere</div></div>
  <div class="admin-label"><span class="admin-avatar"><img src="../assets/images/admin-icon.svg" alt=""></span><span><?php echo h($_SESSION["username"]); ?></span></div>
  <nav class="dashboard-nav" aria-label="Admin navigation">
    <a href="dashboard.php">Dashboard</a>
    <a href="members.php" class="active">Members List</a>
    <a href="events.php" >Event Management</a>
    <a href="recruitment.php">Recruitment</a>
    <a href="fund.php" >Fund</a>
    <a href="inventory.php" >Inventory</a>
    <a href="settings.php" >Settings</a>
  </nav>
  <a class="logout-link" href="../controller/clubController.php?action=logout">Logout</a>
</aside>
<main class="management-main">
  <section class="management-panel">
    <div class="management-heading"><h1>Members List</h1><a class="back-link" href="dashboard.php">Back to Dashboard</a></div>
    <?php
    if (isset($_SESSION["errors"])) { foreach ($_SESSION["errors"] as $error) echo "<p class='form-feedback error'>" . h($error) . "</p>"; unset($_SESSION["errors"]); }
    if (isset($_SESSION["success"])) { echo "<p class='form-feedback success'>" . h($_SESSION["success"]) . "</p>"; unset($_SESSION["success"]); }
    ?>
    <form class="management-form" action="../controller/clubController.php?action=<?php echo $edit_record ? "update_member" : "add_member"; ?>" method="POST">
      <?php if ($edit_record) { ?><input type="hidden" name="id" value="<?php echo h($edit_record["id"]); ?>"><?php } ?>
      <div class="management-fields">
        <label>Member name
          <input type="text" name="name" value="<?php echo h($edit_record["name"] ?? ""); ?>" required>
        </label>
        <label>Email
          <input type="email" name="email" value="<?php echo h($edit_record["email"] ?? ""); ?>" >
        </label>
        <label>Phone
          <input type="text" name="phone" value="<?php echo h($edit_record["phone"] ?? ""); ?>" >
        </label>
        <label>Role / Position
          <input type="text" name="role" value="<?php echo h($edit_record["role"] ?? ""); ?>" required>
        </label>
        <label>Status
          <select name="status" required>
            <?php $current = $edit_record["status"] ?? "Active"; ?>
            <option value="Active" <?php echo $current === "Active" ? "selected" : ""; ?>>Active</option>
            <option value="Inactive" <?php echo $current === "Inactive" ? "selected" : ""; ?>>Inactive</option>
          </select>
        </label>
      </div>
      <div class="management-actions">
        <button type="submit" class="confirm-button"><?php echo $edit_record ? "Update" : "Add"; ?></button>
        <?php if ($edit_record) { ?><a class="cancel-link" href="members.php">Cancel edit</a><?php } ?>
      </div>
    </form>
    <div class="section-toolbar"><h2>All Members List</h2><div class="toolbar-actions"><a class="utility-button" href="../controller/clubController.php?action=export_members">Export CSV</a></div></div>
    <form class="import-bar" action="../controller/clubController.php?action=import_members" method="POST" enctype="multipart/form-data"><label>Import members CSV <input type="file" name="members_csv" accept=".csv,text/csv" required></label><button type="submit" class="utility-button">Import CSV</button><a class="template-link" href="../assets/members-import-template.csv" download>Download template</a></form>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead><tbody>
<?php if (empty($records)) { ?><tr><td colspan="7" class="empty-cell">No records found yet.</td></tr><?php } ?>
<?php foreach ($records as $record) { ?><tr>
<td><?php echo h( $record["name"]); ?></td>
<td><?php echo h( $record["email"]); ?></td>
<td><?php echo h( $record["phone"]); ?></td>
<td><?php echo h( $record["role"]); ?></td>
<td><?php echo h( $record["status"]); ?></td>
<td><?php echo h( $record["created_at"]); ?></td>
<td class="table-actions"><a href="members.php?edit=<?php echo (int)$record["id"]; ?>">Edit</a>
      <form action="../controller/clubController.php?action=delete_member" method="POST" onsubmit="return confirm('Delete this record?');">
        <input type="hidden" name="id" value="<?php echo (int)$record["id"]; ?>"><button type="submit" class="delete-button">Delete</button>
      </form></td></tr><?php } ?>
    </tbody></table></div>
  </section>
</main>
</body></html>
