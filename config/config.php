<?php
declare(strict_types=1);

function env_value(string $key, string $default = ''): string {
    $value = getenv($key);
    return ($value === false || $value === '') ? $default : $value;
}

define('DB_HOST', env_value('DB_HOST', '127.0.0.1'));
define('DB_NAME', env_value('DB_NAME', 'visitor_slideshow'));
define('DB_USER', env_value('DB_USER', 'root'));
define('DB_PASS', env_value('DB_PASS', ''));
define('APP_URL', rtrim(env_value('APP_URL', ''), '/'));
define('UPLOAD_DIR', dirname(__DIR__) . '/storage/uploads');
define('MAX_FILE_SIZE', 5 * 1024 * 1024);
define('MAX_FILES_PER_UPLOAD', 5);
define('SLIDE_DURATION_SECONDS', (int) env_value('SLIDE_DURATION_SECONDS', '300'));

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('visitor_slideshow_session');
    session_start();
}

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Your session expired. Please go back and try again.');
    }
}

function app_url(string $path = ''): string {
    $base = APP_URL;
    if ($base === '') {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        $scheme = $https ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $folder = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
        $base = $scheme . '://' . $host . ($folder === '' ? '' : $folder);
        // API and display pages live at the project root; avoid nested script directories.
        $base = preg_replace('~/api$~', '', $base);
    }
    return $base . ($path !== '' ? '/' . ltrim($path, '/') : '');
}
