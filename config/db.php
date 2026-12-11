<?php
// =============================================
// Bitebook - Database Configuration
// =============================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bitbook');
define('SITE_NAME', 'Bitebook');

// Dynamic SITE_URL detection
if (!defined('SITE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])) : '';
    $projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..'));

    $baseDir = '';
    if (!empty($docRoot) && !empty($projectRoot) && strpos($projectRoot, $docRoot) === 0) {
        $baseDir = substr($projectRoot, strlen($docRoot));
    } elseif (isset($_SERVER['SCRIPT_NAME'])) {
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
        $scriptDir = preg_replace('#/(ajax|admin|includes|database)(/.*)?$#', '', $scriptDir);
        $baseDir = ($scriptDir === '/' || $scriptDir === '\\' || $scriptDir === '.') ? '' : $scriptDir;
    }

    $baseDir = str_replace('\\', '/', $baseDir);
    $baseDir = rtrim($baseDir, '/');
    define('SITE_URL', $protocol . $host . $baseDir);
}

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('<div style="font-family:sans-serif;padding:40px;text-align:center;background:#1a1a2e;color:#ff6b35;min-height:100vh;display:flex;align-items:center;justify-content:center;flex-direction:column;">
        <h1 style="font-size:3rem;">Database Connection Error</h1>
        <p style="font-size:1.2rem;color:#fff;">Could not connect to MySQL. Make sure XAMPP is running.</p>
        <code style="background:#16213e;padding:10px 20px;border-radius:8px;margin-top:10px;">' . htmlspecialchars($e->getMessage()) . '</code>
        <p style="color:#aaa;margin-top:20px;">1. Start XAMPP Apache + MySQL<br>2. Import sql/bitbook.sql into phpMyAdmin</p>
    </div>');
}

if (!ob_get_level()) {
    ob_start();
}
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
