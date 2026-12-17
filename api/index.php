<?php
// Vercel entry point. vercel.json sends every .php request (and "/", "/admin/") here.
// It runs the requested page from the project root so the site works unchanged.
// Not used on XAMPP, where Apache runs the pages directly.

if (getenv('VERCEL') === false) {
    http_response_code(404);
    exit;
}

$__root = realpath(__DIR__ . '/..');
$__rel  = ltrim(rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH)), '/');

// "/admin" → "/admin/" so relative links on that page keep working.
if ($__rel !== '' && substr($__rel, -1) !== '/' && is_dir($__root . '/' . $__rel)) {
    $__query = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: /' . $__rel . '/' . ($__query !== '' ? '?' . $__query : ''), true, 301);
    exit;
}
if ($__rel === '' || substr($__rel, -1) === '/') {
    $__rel .= 'index.php';
}

$__file = realpath($__root . '/' . $__rel);
if (
    $__file === false
    || strpos($__file, $__root . DIRECTORY_SEPARATOR) !== 0
    || strtolower(pathinfo($__file, PATHINFO_EXTENSION)) !== 'php'
    || strpos(str_replace('\\', '/', substr($__file, strlen($__root))), '/api/') === 0
) {
    http_response_code(404);
    echo '<h1>404 Not Found</h1>';
    exit;
}

// Serverless instances do not share files, so keep PHP sessions in MySQL.
require_once $__root . '/includes/db_session.php';
require_once $__root . '/db_connection.php';
db_session_register($con);

// Make the page see the same server values it would under Apache.
$_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = '/' . str_replace('\\', '/', ltrim(substr($__file, strlen($__root)), '/\\'));
$_SERVER['SCRIPT_FILENAME'] = $__file;
chdir(dirname($__file));

unset($__root, $__rel, $__query);
require $__file;
