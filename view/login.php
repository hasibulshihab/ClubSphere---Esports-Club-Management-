<?php
session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}

$last_user = $_COOKIE["last_user"] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ClubSphere — Admin Login</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <main class="login-card">
    <img class="logo" src="../assets/images/aesc-logo.png" alt="AESC logo">
    <h1>Admin Login</h1>

    <?php
    if (isset($_SESSION["errors"])) {
        foreach ($_SESSION["errors"] as $error) {
            echo "<p class='form-feedback error'>" . htmlspecialchars($error) . "</p>";
        }
        unset($_SESSION["errors"]);
    }

    if (isset($_SESSION["success"])) {
        echo "<p class='form-feedback success'>" . htmlspecialchars($_SESSION["success"]) . "</p>";
        unset($_SESSION["success"]);
    }
    ?>

    <form class="login-form" action="../controller/clubController.php?action=login" method="POST">
      <div class="field">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" autocomplete="username"
               value="<?php echo htmlspecialchars($last_user); ?>">
      </div>

      <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password">
      </div>

      <nav class="links" aria-label="Login options">
        <a href="register.php">Create an account</a>
      </nav>

      <button type="submit">Log in</button>
    </form>
  </main>

  <footer class="brand-name">ClubSphere</footer>
  <script src="../assets/script.js" defer></script>
</body>
</html>
