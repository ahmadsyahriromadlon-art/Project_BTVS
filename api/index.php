<?php
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');

try {
    require __DIR__ . '/../public/index.php';
} catch (\Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    echo 'Internal Server Error';
}