<?php
require_once __DIR__ . '/config/config.php';

function fail_upload(string $message): never {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = 'danger';
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php'); exit;
}
verify_csrf();

$name = trim((string)($_POST['full_name'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$consent = isset($_POST['consent']) && $_POST['consent'] === '1';

if (mb_strlen($name) < 2 || mb_strlen($name) > 100) fail_upload('Name must be between 2 and 100 characters.');
if (!preg_match('/^\+?[0-9\s()-]{7,20}$/', $phone)) fail_upload('Please enter a valid phone number.');
if (!$consent) fail_upload('Please provide consent before displaying your photos.');

if (!isset($_FILES['photos']) || !is_array($_FILES['photos']['name'])) fail_upload('Please choose at least one photo.');
$count = count($_FILES['photos']['name']);
if ($count < 1 || $count > MAX_FILES_PER_UPLOAD) fail_upload('Choose between 1 and ' . MAX_FILES_PER_UPLOAD . ' photos.');

$allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
$finfo = new finfo(FILEINFO_MIME_TYPE);
$validated = [];

for ($i = 0; $i < $count; $i++) {
    $error = $_FILES['photos']['error'][$i] ?? UPLOAD_ERR_NO_FILE;
    if ($error !== UPLOAD_ERR_OK) fail_upload('One of the photos could not be uploaded. Please try again.');
    $size = (int)$_FILES['photos']['size'][$i];
    $tmp = $_FILES['photos']['tmp_name'][$i];
    if ($size < 1 || $size > MAX_FILE_SIZE) fail_upload('Each photo must be smaller than 5 MB.');
    $mime = $finfo->file($tmp);
    if (!isset($allowed[$mime]) || @getimagesize($tmp) === false) fail_upload('Only valid JPG, PNG and WebP image files are allowed.');
    $validated[] = [
        'tmp' => $tmp, 'mime' => $mime, 'size' => $size,
        'original' => basename((string)$_FILES['photos']['name'][$i]),
        'stored' => bin2hex(random_bytes(16)) . '.' . $allowed[$mime]
    ];
}

if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0750, true)) fail_upload('Upload folder could not be created.');
if (!is_writable(UPLOAD_DIR)) fail_upload('Upload folder is not writable. Check folder permissions.');

$pdo = db();
$moved = [];
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('INSERT INTO visitors (full_name, phone) VALUES (?, ?) ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), id = LAST_INSERT_ID(id)');
    $stmt->execute([$name, $phone]);
    $visitorId = (int)$pdo->lastInsertId();

    $insertPhoto = $pdo->prepare('INSERT INTO photos (visitor_id, stored_name, original_name, mime_type, file_size, public_consent) VALUES (?, ?, ?, ?, ?, 1)');
    foreach ($validated as $photo) {
        if (!move_uploaded_file($photo['tmp'], UPLOAD_DIR . '/' . $photo['stored'])) {
            throw new RuntimeException('Unable to save an uploaded photo.');
        }
        $moved[] = $photo['stored'];
        $insertPhoto->execute([$visitorId, $photo['stored'], $photo['original'], $photo['mime'], $photo['size']]);
    }

    // On every visit, enqueue all consented photos belonging to this visitor.
    $photoStmt = $pdo->prepare('SELECT id FROM photos WHERE visitor_id = ? AND public_consent = 1 ORDER BY created_at, id');
    $photoStmt->execute([$visitorId]);
    $enqueue = $pdo->prepare("INSERT INTO slideshow_queue (photo_id, status) VALUES (?, 'pending')");
    foreach ($photoStmt->fetchAll() as $row) $enqueue->execute([(int)$row['id']]);

    $pdo->commit();
    $_SESSION['flash_message'] = 'Thank you, ' . $name . '! Your photo(s) have been added to the slideshow.';
    $_SESSION['flash_type'] = 'success';
    header('Location: index.php'); exit;
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    foreach ($moved as $filename) @unlink(UPLOAD_DIR . '/' . $filename);
    error_log('Visitor slideshow upload error: ' . $ex->getMessage());
    fail_upload('Something went wrong while saving your photos. Please try again.');
}
