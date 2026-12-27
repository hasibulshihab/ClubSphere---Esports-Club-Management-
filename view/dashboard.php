<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../model/clubModel.php";
$total_members = getTotalMembers();
$profile_image = getProfileImage((int)$_SESSION["user_id"]);
$events = getEvents();
$fund_balance = getFundBalance();
$upcoming_events = array_filter($events, function($event) { return $event['status'] === 'Upcoming' && $event['event_date'] >= date('Y-m-d'); });
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ClubSphere — Admin Dashboard</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="dashboard-body">
  <aside class="sidebar">
    <div class="sidebar-brand">
      <img src="../assets/images/aesc-logo.png" alt="AESC logo">
      <div>ClubSphere</div>
    </div>

    <div class="admin-label">
      <span class="admin-avatar"><?php if($profile_image && is_file(__DIR__ . "/../assets/uploads/" . basename($profile_image))){ ?><img src="../assets/uploads/<?php echo htmlspecialchars(basename($profile_image)); ?>" alt="Profile picture"><?php } else { ?><img src="../assets/images/admin-icon.svg" alt=""><?php } ?></span>
      <span><?php echo htmlspecialchars($_SESSION["username"]); ?></span>
    </div>

    <nav class="dashboard-nav" aria-label="Admin navigation">
      <a href="members.php">Members List</a>
      <a href="events.php">Event Management</a>
      <a href="recruitment.php">Recruitment</a>
      <a href="fund.php">Fund</a>
      <a href="inventory.php">Inventory</a>
      <a href="settings.php">Settings</a>
    </nav>

    <a class="logout-link" href="../controller/clubController.php?action=logout">Logout</a>
  </aside>

  <main class="dashboard-main">
    <section class="stats-row" aria-label="Club overview">
      <article class="stat-card top-team-card">
        <img class="prx-logo" src="../assets/images/prx-logo.png" alt="PRX logo">
        <p>Top Team</p>
      </article>

      <article class="stat-card" id="members">
        <img class="stat-icon" src="../assets/images/members-icon.svg" alt="Members">
        <p>Total Members:<br><?php echo htmlspecialchars($total_members); ?></p>
      </article>

      <article class="stat-card" id="fund">
        <img class="stat-icon" src="../assets/images/fund-icon.svg" alt="Club fund">
        <p>Club Fund:<br><?php echo number_format((float)$fund_balance, 2); ?> BDT</p>
      </article>
    </section>

    <section class="events-panel" id="events">
      <h1>Upcoming Events</h1>
      <div class="events-frame">
        <div class="events-frame-top"></div>
        <div class="events-list">
          <?php if (empty($upcoming_events)) { ?><div class="events-empty">There is no upcoming event currently</div><?php } ?>
          <?php foreach ($upcoming_events as $event) { ?>
            <article class="dashboard-event"><strong><?php echo htmlspecialchars($event["title"]); ?></strong>
              <span><?php echo htmlspecialchars($event["event_date"]); ?> · <?php echo htmlspecialchars($event["location"]); ?></span>
            </article>
          <?php } ?>
        </div>
      </div>
    </section>
  </main>
  <script src="../assets/script.js" defer></script>
</body>
</html>
