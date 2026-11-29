<?php
session_start();
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign In — Student Consultation Booking System</title>
  <link rel="stylesheet" href="css/base.css" />
  <link rel="stylesheet" href="css/login.css" />
</head>
<body class="login-body">
  <main class="login-card">
    <div class="brand-badge">STIWK2014 • SCBS</div>
    <h1>Consultation Booking Portal</h1>
    <p class="login-subtitle">Sign in as a Student, Lecturer, or Administrator to access your dashboard.</p>

    <?php if ($error !== ''): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form action="actions/login_process.php" method="POST">
      <div class="form-group">
        <label for="user_id_input">Matric / Staff / Admin ID</label>
        <input type="text" id="user_id_input" name="user_id" value="294812" placeholder="e.g. 294812, LEC101, ADM001" required />
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" value="student123" placeholder="Enter password" required />
      </div>
      <button type="submit" class="btn btn-primary btn-full">Sign In</button>
    </form>

    <div class="demo-accounts">
      <div class="demo-title">Quick Fill Dummy Accounts</div>
      <div class="demo-grid">
        <button type="button" class="demo-pill" data-fill-login data-id="294812" data-pass="student123">
          <strong>Student</strong>
          <span>294812 / student123</span>
        </button>
        <button type="button" class="demo-pill" data-fill-login data-id="LEC101" data-pass="lecturer123">
          <strong>Lecturer</strong>
          <span>LEC101 / lecturer123</span>
        </button>
        <button type="button" class="demo-pill" data-fill-login data-id="ADM001" data-pass="admin123">
          <strong>Admin</strong>
          <span>ADM001 / admin123</span>
        </button>
      </div>
    </div>
  </main>

  <script src="js/ui.js"></script>
</body>
</html>
