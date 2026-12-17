<?php
// Database settings come from environment variables (set them in Vercel → Settings → Environment Variables).
// When they are not set, the defaults below match a fresh local XAMPP install.
if (!function_exists('db_env')) {
    function db_env($name, $default)
    {
        $value = getenv($name);
        return ($value === false || $value === '') ? $default : $value;
    }
}

$db_host = db_env('DB_HOST', 'localhost');
$db_port = (int) db_env('DB_PORT', 3306);
$db_user = db_env('DB_USER', 'root');
$db_pass = db_env('DB_PASS', '');
$db_name = db_env('DB_NAME', 'book_db');
$db_ssl  = in_array(strtolower(db_env('DB_SSL', '')), ['1', 'true', 'yes', 'on'], true);

$con = mysqli_init();
$flags = 0;
if ($db_ssl) {
    // Most hosted MySQL services (Aiven, TiDB Cloud, Railway…) need TLS.
    $ca = db_env('DB_SSL_CA', '');
    if ($ca === '') {
        foreach (['/etc/pki/tls/certs/ca-bundle.crt', '/etc/ssl/certs/ca-certificates.crt'] as $bundle) {
            if (is_readable($bundle)) {
                $ca = $bundle;
                break;
            }
        }
    }
    mysqli_ssl_set($con, null, null, $ca !== '' ? $ca : null, null, null);
    $flags |= MYSQLI_CLIENT_SSL;
}

try {
    mysqli_real_connect($con, $db_host, $db_user, $db_pass, $db_name, $db_port, null, $flags);
} catch (mysqli_sql_exception $ex) {
    error_log('Database connection failed: ' . $ex->getMessage());
    http_response_code(500);
    die('Connection Failed: the database is not available.');
}

unset($db_host, $db_port, $db_user, $db_pass, $db_name, $db_ssl, $ca, $flags, $bundle);

mysqli_set_charset($con, 'utf8mb4');

if (!function_exists('e')) {
    /** Escape a value for safe output inside HTML. */
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
