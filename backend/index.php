<?php
require_once 'config.php';
require_once 'URLShortener.php';

// Get the short code from the URL
$requestUri = $_SERVER['REQUEST_URI'];
$shortCode = trim(parse_url($requestUri, PHP_URL_PATH), '/');

if (empty($shortCode)) {
    http_response_code(404);
    echo json_encode(['error' => 'Short code is required']);
    exit();
}

$shortener = new URLShortener();
$result = $shortener->getOriginalURL($shortCode);

if (isset($result['error'])) {
    http_response_code(404);
    header('Content-Type: text/html');
    echo '<!DOCTYPE html>
<html>
<head>
    <title>URL Not Found</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
        h1 { color: #e74c3c; }
    </style>
</head>
<body>
    <h1>404 - Short URL Not Found</h1>
    <p>The short code you requested does not exist.</p>
    <a href="http://localhost:3000">Go back to homepage</a>
</body>
</html>';
} else {
    // Redirect to original URL
    header('Location: ' . $result['original_url'], true, 301);
    exit();
}
