<?php
session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ClubSphere — Register</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <main class="register-card">
    <img class="logo" src="../assets/images/aesc-logo.png" alt="AESC logo">
    <h1>Register</h1>

    <?php
    if (isset($_SESSION["errors"])) {
        foreach ($_SESSION["errors"] as $error) {
            echo "<p class='form-feedback error'>" . htmlspecialchars($error) . "</p>";
        }
        unset($_SESSION["errors"]);
    }
    ?>

    <form class="register-form" action="../controller/clubController.php?action=register" method="POST">
      <div class="field">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" autocomplete="username" required>
      </div>

      <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="new-password" required>
      </div>

      <div class="field">
        <label for="confirm-password">Confirm Password</label>
        <input id="confirm-password" name="confirm_password" type="password" autocomplete="new-password" required>
      </div>

      <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" autocomplete="email" required>
      </div>

      <label class="terms">
        <input type="checkbox" name="terms" value="accepted" required>
        <span>I agree to terms and conditions of the club</span>
      </label>
      <small id="termsError" class="validation-error"></small>

      <button type="submit">Register</button>
      <a class="account-link" href="login.php">Already have an account? Log in</a>
    </form>
  </main>

  <footer class="brand-name">ClubSphere</footer>
  <script src="../assets/script.js" defer></script>
</body>
</html>
