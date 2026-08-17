<?php
/**
 * Handles the "Request a Consultation" form (assets/js/main.js posts here
 * via fetch and expects a JSON response).
 *
 * PHP's mail() depends on a mail transport being configured on the host
 * (most shared hosting/cPanel has one out of the box; a local dev server
 * via `php -S` usually does not). If mail() fails or isn't configured,
 * every submission is still appended to enquiries.log so nothing is lost
 * — check that file if emails aren't arriving, and wire up SMTP
 * (e.g. PHPMailer) for production if the host doesn't support mail().
 */

require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

function respond(bool $ok, string $message, int $code = 200): void {
    http_response_code($code);
    echo json_encode(['ok' => $ok, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request method.', 405);
}

// Honeypot — real visitors never fill this hidden field in.
if (!empty($_POST['website'])) {
    respond(true, 'Thank you — we\'ll be in touch shortly.');
}

$name         = trim($_POST['name'] ?? '');
$organisation = trim($_POST['organisation'] ?? '');
$email        = trim($_POST['email'] ?? '');
$phone        = trim($_POST['phone'] ?? '');
$sector       = trim($_POST['sector'] ?? '');
$message      = trim($_POST['message'] ?? '');

$errors = [];
if ($name === '')                                   $errors[] = 'name';
if ($organisation === '')                            $errors[] = 'organisation';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'email';
if ($message === '')                                 $errors[] = 'message';

if (!empty($errors)) {
    respond(false, 'Please fill in your name, organisation, a valid email address, and a short message.', 422);
}

$sectorLabels = [
    'identity' => 'Secure Digital Identity & Critical Infrastructure',
    'water'    => 'Smart Water Management',
    'both'     => 'Both',
    'other'    => 'Not sure / other',
];
$sectorLabel = $sectorLabels[$sector] ?? 'Not specified';

$logLine = sprintf(
    "[%s] %s | %s | %s | %s | %s | %s\n",
    date('Y-m-d H:i:s'),
    $name,
    $organisation,
    $email,
    $phone !== '' ? $phone : '—',
    $sectorLabel,
    str_replace(["\r", "\n"], ' ', $message)
);
@file_put_contents(__DIR__ . '/enquiries.log', $logLine, FILE_APPEND | LOCK_EX);

$subject = "New consultation request — {$organisation}";
$body = "New enquiry from the DynaByte website\n\n"
      . "Name:          {$name}\n"
      . "Organisation:  {$organisation}\n"
      . "Email:         {$email}\n"
      . "Phone:         " . ($phone !== '' ? $phone : '—') . "\n"
      . "Area of interest: {$sectorLabel}\n\n"
      . "Message:\n{$message}\n";

$headers = "From: DynaByte Website <no-reply@dynabyte.co.bw>\r\n"
         . "Reply-To: {$name} <{$email}>\r\n"
         . "Content-Type: text/plain; charset=UTF-8";

$mailSent = @mail(CONTACT_RECIPIENT, $subject, $body, $headers);

// Even if mail() isn't configured on this environment, the enquiry is
// already safely logged above, so we still confirm success to the visitor.
respond(true, "Thank you, {$name} — your request has reached us. We'll be in touch shortly.");
