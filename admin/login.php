<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
if (is_admin()) {
  header('Location: dashboard.php');
  exit;
}
$error = '';
$passwordResetComplete = ($_GET['password_reset'] ?? '') === 'success';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $stmt = $pdo->prepare("SELECT * FROM admins WHERE email=? LIMIT 1");
  $stmt->execute([$email]);
  $admin = $stmt->fetch();
  if ($admin && password_verify($password, $admin['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_name'] = $admin['name'];
    header('Location: dashboard.php');
    exit;
  } else
    $error = 'Email or password is incorrect.';

}
?><!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Login | ROKY</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="admin-body">
  <div class="admin-panel"><a class="brand" href="../index.php"><span
        class="brand-mark">R</span><span><strong>ROKY</strong><small>ADMINISTRATION</small></span></a><span
      class="eyebrow">SECURE AREA</span>
    <h1>Welcome back.</h1>
    <p>Sign in to manage website projects and enquiries.</p>
    <?php if ($passwordResetComplete): ?><div class="alert success" role="status">Your password has been updated. Sign in with your new password.</div><?php endif; ?>
    <?php if ($error): ?><div class="alert error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <label>Email address<input type="email" name="email" autocomplete="username" required></label>
      <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
      <button class="btn btn-dark" type="submit">Sign in →</button>
    </form>
    <a class="forgot-password" href="forgot_password.php">Forgot password?</a>
    <a class="back-link" href="../index.php">← Back to website</a>
  </div>
</body>

</html>