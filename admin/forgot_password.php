<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/password_reset.php';

if (is_admin()) {
    header('Location: dashboard.php');
    exit;
}

$submitted = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $submitted = true;
    $emailInput = $_POST['email'] ?? '';
    $email = is_string($emailInput) ? trim($emailInput) : '';

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $pdo->prepare('SELECT id, email FROM admins WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin) {
            $recentRequest = $pdo->prepare(
                'SELECT id FROM admin_password_resets
                 WHERE admin_id = ? AND created_at > DATE_SUB(CURRENT_TIMESTAMP, INTERVAL 60 SECOND)
                 LIMIT 1'
            );
            $recentRequest->execute([$admin['id']]);

            if (!$recentRequest->fetch()) {
                $settings = password_reset_mail_settings();
                if ($settings === null) {
                    error_log('Admin password reset email is not configured. Set ROKY_BASE_URL and ROKY_PASSWORD_RESET_FROM.');
                } else {
                    $token = bin2hex(random_bytes(32));
                    $tokenHash = hash('sha256', $token);
                    $expiresAt = date('Y-m-d H:i:s', time() + 3600);

                    $insert = $pdo->prepare(
                        'INSERT INTO admin_password_resets (admin_id, token_hash, expires_at) VALUES (?, ?, ?)'
                    );
                    $insert->execute([$admin['id'], $tokenHash, $expiresAt]);
                    $resetUrl = $settings['base_url'] . '/admin/reset_password.php?token=' . rawurlencode($token);

                    if (!send_admin_password_reset_email($admin['email'], $resetUrl, $settings['from_email'])) {
                        $delete = $pdo->prepare('DELETE FROM admin_password_resets WHERE token_hash = ?');
                        $delete->execute([$tokenHash]);
                        error_log('Unable to send an admin password reset email. Check the PHP mail configuration.');
                    }
                }
            }
        }
    }
}
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Forgot Password | ROKY</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
  <div class="admin-panel">
    <a class="brand" href="../index.php"><span class="brand-mark">R</span><span><strong>ROKY</strong><small>ADMINISTRATION</small></span></a>
    <span class="eyebrow">ACCOUNT RECOVERY</span>
    <h1>Reset your password.</h1>
    <?php if ($submitted): ?>
      <div class="alert success" role="status">If an administrator account matches that email address, reset instructions will be sent.</div>
    <?php else: ?>
      <p>Enter your administrator email and we’ll send a password reset link if the account exists.</p>
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Email address<input type="email" name="email" autocomplete="email" maxlength="190" required></label>
        <button class="btn btn-dark" type="submit">Send reset link</button>
      </form>
    <?php endif; ?>
    <a class="back-link" href="login.php">← Back to sign in</a>
  </div>
</body>
</html>
