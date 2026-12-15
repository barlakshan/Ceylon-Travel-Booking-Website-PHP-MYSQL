<?php
session_start();
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['username'], $_POST['password'])) {
    header('Location: admin.php');
    exit;
}

$uname = trim($_POST['username']);
$password = $_POST['password'];

$stmt = mysqli_prepare($con, "SELECT user, password FROM login_form WHERE user = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $uname);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Accept password_hash() hashes; fall back to the existing plain-text passwords.
$valid = $row && (password_verify($password, $row['password']) || hash_equals((string) $row['password'], $password));

if ($valid) {
    session_regenerate_id(true);
    $_SESSION['admin'] = $row['user'];
    header('Location: admin/index.php');
} else {
    header('Location: login_error.php');
}
exit;
