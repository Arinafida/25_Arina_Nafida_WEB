<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// Mengirimkan Token Keamanan
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$headers = function_exists('apache_request_headers') ? apache_request_headers() : [];
$csrfHeader = $headers['Csrf-Token'] ?? ($headers['csrf-token'] ?? ($_SERVER['HTTP_CSRF_TOKEN'] ?? null));

if ($csrfHeader !== null) {
    if (!hash_equals($_SESSION['csrf_token'], $csrfHeader)) {
        exit(json_encode(['error' => 'Wrong CSRF token.']));
    }
} else {
    exit(json_encode(['error' => 'No CSRF token.']));
}
