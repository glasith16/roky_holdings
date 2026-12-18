<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (is_admin()) {
    header('Location: dashboard.php');
    exit;
}

$token = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['token'] ?? '')
    : ($_GET['token'] ?? '');
$tokenIsValidFormat = is_string($token) && preg_match('/^[a-f0-9]{64}$/', $token) === 1;
$tokenHash = $tokenIsValidFormat ? hash('sha256', $token) : '';
$error = '';
$tokenIsUsable = false;

if ($tokenIsValidFormat) {
    $checkToken = $pdo->prepare(
        'SELECT id FROM admin_password_resets
         WHERE token_hash = ? AND used_at IS NULL AND expires_at > CURRENT_TIMESTAMP'
    );
    $checkToken->execute([$tokenHash]);
    $tokenIsUsable = (bool) $checkToken->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $password = $_POST['password'] ?? '';
    $passwordConfirmation = $_POST['password_confirmation'] ?? '';
    $passwordLength = is_string($password)
        ? (function_exists('mb_strlen') ? mb_strlen($password, 'UTF-8') : strlen($password))
        : 0;

    if (!$tokenIsUsable) {
        $error = 'This reset link is invalid or expired. Request a new one.';
    } elseif ($passwordLength < 12) {
        $error = 'Use a password with at least 12 characters.';
    } elseif ($password !== $passwordConfirmation) {
        $error = 'The passwords do not match.';
    } else {
        $pdo->beginTransaction();
        $findReset = $pdo->prepare(
            'SELECT id, admin_id FROM admin_password_resets
             WHERE token_hash = ? AND used_at IS NULL AND expires_at > CURRENT_TIMESTAMP
             LIMIT 1 FOR UPDATE'
        );
        $findReset->execute([$tokenHash]);
        $reset = $findReset->fetch();

        if (!$reset) {
            $pdo->rollBack();
            $tokenIsUsable = false;
            $error = 'This reset link is invalid or expired. Request a new one.';
        } else {
            $updatePassword = $pdo->prepare('UPDATE admins SET password_hash = ? WHERE id = ?');
            $updatePassword->execute([password_hash($password, PASSWORD_DEFAULT), $reset['admin_id']]);

            $consumeTokens = $pdo->prepare(
                'UPDATE admin_password_resets SET used_at = CURRENT_TIMESTAMP
                 WHERE admin_id = ? AND used_at IS NULL'
            );
            $consumeTokens->execute([$reset['admin_id']]);
            $pdo->commit();
            header('Location: login.php?password_reset=success');
            exit;
        }
    }
}

if (!$tokenIsUsable && $error === '') {
    $error = 'This reset link is invalid or expired. Request a new one.';
}
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Set New Password | ROKY</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
  <div class="admin-panel">
    <a class="brand" href="../index.php"><span class="brand-mark">R</span><span><strong>ROKY</strong><small>ADMINISTRATION</small></span></a>
    <span class="eyebrow">ACCOUNT RECOVERY</span>
    <h1>Choose a new password.</h1>
    <?php if ($error): ?><div class="alert error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <?php if ($tokenIsUsable): ?>
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <label>New password<input type="password" name="password" minlength="12" maxlength="255" autocomplete="new-password" required></label>
        <label>Confirm new password<input type="password" name="password_confirmation" minlength="12" maxlength="255" autocomplete="new-password" required></label>
        <button class="btn btn-dark" type="submit">Save new password</button>
      </form>
    <?php endif; ?>
    <a class="back-link" href="login.php">← Back to sign in</a>
  </div>
</body>
</html>
