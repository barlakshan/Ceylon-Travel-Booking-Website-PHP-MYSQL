<?php
require 'db_connection.php';

if (!isset($_POST['send_inquiry'])) {
   header('Location: contact.php');
   exit;
}

$fields = ['name', 'email', 'phone', 'address', 'location', 'message'];
$data = [];
foreach ($fields as $field) {
   $data[$field] = trim($_POST[$field] ?? '');
}

$stmt = mysqli_prepare($con, "INSERT INTO inquiry_form (name, email, phone, address, location, message) VALUES (?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, 'ssssss', ...array_values($data));

header('Location: contact.php?sent=' . (mysqli_stmt_execute($stmt) ? '1' : '0'));
exit;
