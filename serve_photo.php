<?php
require_once __DIR__ . '/config/config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(404); exit; }
$stmt = db()->prepare('SELECT stored_name, mime_type FROM photos WHERE id = ? AND public_consent = 1');
$stmt->execute([$id]);
$photo = $stmt->fetch();
if (!$photo) { http_response_code(404); exit; }
$path = UPLOAD_DIR . '/' . basename($photo['stored_name']);
if (!is_file($path)) { http_response_code(404); exit; }
header('Content-Type: ' . $photo['mime_type']);
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: public, max-age=60');
readfile($path);
