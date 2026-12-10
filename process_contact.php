<?php
/**
 * Contact form submission processor for QuickPOS.
 * Accepts POST requests only, validates input server-side,
 * and redirects either back to the form with errors or to thank-you.php.
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo '405 Method Not Allowed. This endpoint accepts POST requests only.';
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/validation.php';

// Verify CSRF token if one was generated in the session
$submittedToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
$sessionToken = isset($_SESSION['csrf_token']) && is_string($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : '';

if ($sessionToken !== '' && !hash_equals($sessionToken, $submittedToken)) {
    $_SESSION['contact_errors'] = [
        'form' => 'Your session expired. Please submit the form again.',
    ];
    $_SESSION['contact_old'] = [
        'name' => isset($_POST['name']) && is_string($_POST['name']) ? trim($_POST['name']) : '',
        'email' => isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '',
        'message' => isset($_POST['message']) && is_string($_POST['message']) ? trim($_POST['message']) : '',
    ];
    header('Location: index.php#contact');
    exit;
}

$result = validateContactForm($_POST);

if (!$result['valid']) {
    $_SESSION['contact_errors'] = $result['errors'];
    $_SESSION['contact_old'] = $result['values'];
    header('Location: index.php#contact');
    exit;
}

// Clear any previous form errors/old values and mark submission as successful
unset($_SESSION['contact_errors'], $_SESSION['contact_old']);
$_SESSION['contact_submitted'] = true;

header('Location: thank-you.php');
exit;
