<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['admin'])) {
    http_response_code(401);

    echo json_encode([
        'success' => false,
        'error' => 'Nu sunteti autentificat ca admin'
    ]);
    exit;
}

echo json_encode(['success' => true]);
