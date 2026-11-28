<?php

require_once __DIR__ . '/env.php';

$smtpPort = (int) (cms_env('SMTP_PORT', 587) ?: 587);
$defaultEncryption = $smtpPort === 465 ? 'ssl' : 'tls';

return [
    'companyName' => (string) (cms_env('COMPANY_NAME', 'SARGNEXUS CMS') ?: 'SARGNEXUS CMS'),
    'companyLogo' => (string) (cms_env('COMPANY_LOGO', '/uploads/logo.png') ?: '/uploads/logo.png'),
    'adminEmail' => (string) (cms_env('ADMIN_EMAIL', 'admin@example.com') ?: 'admin@example.com'),
    'senderEmail' => (string) (cms_env('SENDER_EMAIL', 'noreply@example.com') ?: 'noreply@example.com'),
    'senderName' => (string) (cms_env('SENDER_NAME', 'SARGNEXUS CMS') ?: 'SARGNEXUS CMS'),
    'enableLoginOtp' => filter_var(cms_env('ENABLE_LOGIN_OTP', false), FILTER_VALIDATE_BOOLEAN),
    'smtpHost' => (string) (cms_env('SMTP_HOST', 'smtp.gmail.com') ?: 'smtp.gmail.com'),
    'smtpPort' => $smtpPort,
    'smtpEncryption' => strtolower((string) (cms_env('SMTP_ENCRYPTION', $defaultEncryption) ?: $defaultEncryption)),
    'smtpUser' => (string) (cms_env('SMTP_USER', '') ?? ''),
    'smtpPass' => (string) (cms_env('SMTP_PASS', '') ?? ''),
];
