<?php
session_start();
if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit(); }
require_once __DIR__ . "/../model/clubModel.php";
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8"); }

$records = getEvents();
$edit_record = isset($_GET["edit"]) ? getEvent((int)$_GET["edit"]) : null;
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ClubSphere — Event Management</title><link rel="stylesheet" href="../assets/style.css"></head>
<body class="management-body">
<aside class="sidebar">
  <div class="sidebar-brand"><img src="../assets/images/aesc-logo.png" alt="AESC logo"><div>ClubSphere</div></div>
  <div class="admin-label"><span class="admin-avatar"><img src="../assets/images/admin-icon.svg" alt=""></span><span><?php echo h($_SESSION["username"]); ?></span></div>
  <nav class="dashboard-nav" aria-label="Admin navigation">
    <a href="dashboard.php">Dashboard</a>
    <a href="members.php" >Members List</a>
    <a href="events.php" class="active">Event Management</a>
    <a href="recruitment.php">Recruitment</a>
    <a href="fund.php" >Fund</a>
    <a href="inventory.php" >Inventory</a>
    <a href="settings.php" >Settings</a>
  </nav>
  <a class="logout-link" href="../controller/clubController.php?action=logout">Logout</a>
</aside>
<main class="management-main">
  <section class="management-panel">
    <div class="management-heading"><h1>Event Management</h1><a class="back-link" href="dashboard.php">Back to Dashboard</a></div>
    <?php
    if (isset($_SESSION["errors"])) { foreach ($_SESSION["errors"] as $error) echo "<p class='form-feedback error'>" . h($error) . "</p>"; unset($_SESSION["errors"]); }
    if (isset($_SESSION["success"])) { echo "<p class='form-feedback success'>" . h($_SESSION["success"]) . "</p>"; unset($_SESSION["success"]); }
    ?>
    <form class="management-form" action="../controller/clubController.php?action=<?php echo $edit_record ? "update_event" : "add_event"; ?>" method="POST">
      <?php if ($edit_record) { ?><input type="hidden" name="id" value="<?php echo h($edit_record["id"]); ?>"><?php } ?>
      <div class="management-fields">
        <label>Event title
          <input type="text" name="title" value="<?php echo h($edit_record["title"] ?? ""); ?>" required>
        </label>
        <label>Event date
          <input type="date" name="event_date" value="<?php echo h($edit_record["event_date"] ?? ""); ?>" required>
        </label>
        <label>Location
          <input type="text" name="location" value="<?php echo h($edit_record["location"] ?? ""); ?>" >
        </label>
        <label>Description
          <textarea name="description" rows="2"><?php echo h($edit_record["description"] ?? ""); ?></textarea>
        </label>
        <label>Status
          <select name="status" required>
            <?php $current = $edit_record["status"] ?? "Upcoming"; ?>
            <option value="Upcoming" <?php echo $current === "Upcoming" ? "selected" : ""; ?>>Upcoming</option>
            <option value="Completed" <?php echo $current === "Completed" ? "selected" : ""; ?>>Completed</option>
            <option value="Cancelled" <?php echo $current === "Cancelled" ? "selected" : ""; ?>>Cancelled</option>
          </select>
        </label>
      </div>
      <div class="management-actions">
        <button type="submit" class="confirm-button"><?php echo $edit_record ? "Update" : "Add"; ?></button>
        <?php if ($edit_record) { ?><a class="cancel-link" href="events.php">Cancel edit</a><?php } ?>
      </div>
    </form>
    <h2>All Event Management</h2>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>Event</th><th>Date</th><th>Location</th><th>Description</th><th>Status</th><th>Details</th><th>Actions</th></tr></thead><tbody>
<?php if (empty($records)) { ?><tr><td colspan="7" class="empty-cell">No records found yet.</td></tr><?php } ?>
<?php foreach ($records as $record) { ?><tr>
<td><?php echo h( $record["title"]); ?></td>
<td><?php echo h( $record["event_date"]); ?></td>
<td><?php echo h( $record["location"]); ?></td>
<td><?php echo h( $record["description"]); ?></td>
<td><?php echo h( $record["status"]); ?></td>
<td><button type="button" class="expand-button" aria-expanded="false" data-detail-toggle="event-<?php echo (int)$record["id"]; ?>">+</button></td><td class="table-actions"><a href="events.php?edit=<?php echo (int)$record["id"]; ?>">Edit</a>
      <form action="../controller/clubController.php?action=delete_event" method="POST" onsubmit="return confirm('Delete this record?');">
        <input type="hidden" name="id" value="<?php echo (int)$record["id"]; ?>"><button type="submit" class="delete-button">Delete</button>
      </form></td></tr><tr class="detail-row" id="event-<?php echo (int)$record["id"]; ?>" hidden><td colspan="7"><div class="detail-content"><strong><?php echo h($record["title"]); ?></strong><p><?php echo h($record["description"] ?: "No additional description."); ?></p><span>Created: <?php echo h($record["created_at"] ?? ""); ?></span></div></td></tr><?php } ?>
    </tbody></table></div>
  </section>
</main>
</body></html>
