<?php
session_start();
if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit(); }
require_once __DIR__ . "/../model/clubModel.php";
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8"); }

$records = getInventory();
$edit_record = isset($_GET["edit"]) ? getInventoryItem((int)$_GET["edit"]) : null;
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ClubSphere — Inventory</title><link rel="stylesheet" href="../assets/style.css"></head>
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
    <a href="inventory.php" class="active">Inventory</a>
    <a href="settings.php" >Settings</a>
  </nav>
  <a class="logout-link" href="../controller/clubController.php?action=logout">Logout</a>
</aside>
<main class="management-main">
  <section class="management-panel">
    <div class="management-heading"><h1>Inventory</h1><a class="back-link" href="dashboard.php">Back to Dashboard</a></div>
    <?php
    if (isset($_SESSION["errors"])) { foreach ($_SESSION["errors"] as $error) echo "<p class='form-feedback error'>" . h($error) . "</p>"; unset($_SESSION["errors"]); }
    if (isset($_SESSION["success"])) { echo "<p class='form-feedback success'>" . h($_SESSION["success"]) . "</p>"; unset($_SESSION["success"]); }
    ?>
    <form class="management-form" action="../controller/clubController.php?action=<?php echo $edit_record ? "update_inventory" : "add_inventory"; ?>" method="POST">
      <?php if ($edit_record) { ?><input type="hidden" name="id" value="<?php echo h($edit_record["id"]); ?>"><?php } ?>
      <div class="management-fields">
        <label>Item name
          <input type="text" name="item_name" value="<?php echo h($edit_record["item_name"] ?? ""); ?>" required>
        </label>
        <label>Category
          <input type="text" name="category" value="<?php echo h($edit_record["category"] ?? ""); ?>" >
        </label>
        <label>Quantity
          <input type="number" name="quantity" value="<?php echo h($edit_record["quantity"] ?? ""); ?>" required>
        </label>
        <label>Condition
          <select name="item_condition" required>
            <?php $current = $edit_record["item_condition"] ?? "Good"; ?>
            <option value="Good" <?php echo $current === "Good" ? "selected" : ""; ?>>Good</option>
            <option value="Fair" <?php echo $current === "Fair" ? "selected" : ""; ?>>Fair</option>
            <option value="Needs Repair" <?php echo $current === "Needs Repair" ? "selected" : ""; ?>>Needs Repair</option>
          </select>
        </label>
        <label>Notes
          <textarea name="notes" rows="2"><?php echo h($edit_record["notes"] ?? ""); ?></textarea>
        </label>
      </div>
      <div class="management-actions">
        <button type="submit" class="confirm-button"><?php echo $edit_record ? "Update" : "Add"; ?></button>
        <?php if ($edit_record) { ?><a class="cancel-link" href="inventory.php">Cancel edit</a><?php } ?>
      </div>
    </form>
    <h2>All Inventory</h2>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>Item</th><th>Category</th><th>Quantity</th><th>Condition</th><th>Notes</th><th>Details</th><th>Actions</th></tr></thead><tbody>
<?php if (empty($records)) { ?><tr><td colspan="7" class="empty-cell">No records found yet.</td></tr><?php } ?>
<?php foreach ($records as $record) { ?><tr>
<td><?php echo h( $record["item_name"]); ?></td>
<td><?php echo h( $record["category"]); ?></td>
<td><?php echo h( $record["quantity"]); ?></td>
<td><?php echo h( $record["item_condition"]); ?></td>
<td><?php echo h( $record["notes"]); ?></td>
<td><button type="button" class="expand-button" aria-expanded="false" data-detail-toggle="inventory-<?php echo (int)$record["id"]; ?>">+</button></td><td class="table-actions"><a href="inventory.php?edit=<?php echo (int)$record["id"]; ?>">Edit</a>
      <form action="../controller/clubController.php?action=delete_inventory" method="POST" onsubmit="return confirm('Delete this record?');">
        <input type="hidden" name="id" value="<?php echo (int)$record["id"]; ?>"><button type="submit" class="delete-button">Delete</button>
      </form></td></tr><tr class="detail-row" id="inventory-<?php echo (int)$record["id"]; ?>" hidden><td colspan="7"><div class="detail-content"><strong><?php echo h($record["item_name"]); ?></strong><p><?php echo h($record["notes"] ?: "No notes added."); ?></p><span>Item ID: #<?php echo (int)$record["id"]; ?> · Added: <?php echo h($record["created_at"] ?? ""); ?></span></div></td></tr><?php } ?>
    </tbody></table></div>
  </section>
</main>
</body></html>
