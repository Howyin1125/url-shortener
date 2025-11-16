<?php
require_once 'config.php';
require_once 'URLShortener.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

// Get JSON input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!isset($data['url'])) {
    http_response_code(400);
    echo json_encode(['error' => 'URL parameter is required']);
    exit();
}

$shortener = new URLShortener();
$result = $shortener->createShortURL($data['url']);

if (isset($result['error'])) {
    http_response_code(400);
    echo json_encode($result);
} else {
    http_response_code(201);
    echo json_encode($result);
}
