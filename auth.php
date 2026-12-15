<?php
// Include at the top of every admin-only page or action.
// Redirects to the login page unless an admin is logged in.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['admin'])) {
    // Build an absolute path to admin.php so this works from both / and /admin/.
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    if (basename($base) === 'admin') {
        $base = rtrim(dirname($base), '/');
    }
    header('Location: ' . $base . '/admin.php');
    exit;
}
