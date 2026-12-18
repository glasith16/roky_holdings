<?php

function password_reset_mail_settings(): ?array
{
    $baseUrl = rtrim(trim((string) getenv('ROKY_BASE_URL')), '/');
    $fromEmail = trim((string) getenv('ROKY_PASSWORD_RESET_FROM'));
    $parts = $baseUrl !== '' ? parse_url($baseUrl) : false;

    if (!is_array($parts)
        || !filter_var($baseUrl, FILTER_VALIDATE_URL)
        || !isset($parts['scheme'], $parts['host'])
        || isset($parts['user'])
        || isset($parts['pass'])
        || isset($parts['query'])
        || isset($parts['fragment'])
        || !filter_var($fromEmail, FILTER_VALIDATE_EMAIL)
    ) {
        return null;
    }

    $scheme = strtolower($parts['scheme']);
    $host = strtolower($parts['host']);
    $isLocalHost = in_array($host, ['localhost', '127.0.0.1', '::1'], true);
    if ($scheme !== 'https' && !($scheme === 'http' && $isLocalHost)) {
        return null;
    }

    return ['base_url' => $baseUrl, 'from_email' => $fromEmail];
}

function send_admin_password_reset_email(string $to, string $resetUrl, string $fromEmail): bool
{
    $subject = 'ROKY Holdings admin password reset';
    $body = "A password reset was requested for your ROKY Holdings admin account.\r\n\r\n"
        . "Use this link within 60 minutes to choose a new password:\r\n"
        . $resetUrl . "\r\n\r\n"
        . "If you did not request this change, you can ignore this email.\r\n";
    $headers = [
        'From: ROKY Holdings <' . $fromEmail . '>',
        'Content-Type: text/plain; charset=UTF-8',
    ];

    return mail($to, $subject, $body, implode("\r\n", $headers));
}
