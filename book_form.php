<?php
require 'db_connection.php';

if (!isset($_POST['send'])) {
   header('Location: book.php');
   exit;
}

$fields = ['name', 'email', 'phone', 'address', 'location', 'guests', 'arrivals', 'leaving',
           'card_name', 'card_number', 'exp_month', 'exp_year', 'city', 'state', 'zip', 'cvv'];

$data = [];
foreach ($fields as $field) {
   $data[$field] = trim($_POST[$field] ?? '');
   if ($data[$field] === '') {
      exit('Please fill in all fields. <a href="book.php">Go back</a>');
   }
}

if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
   exit('Please enter a valid email address. <a href="book.php">Go back</a>');
}
if (!ctype_digit($data['guests']) || (int) $data['guests'] < 1) {
   exit('Number of guests must be a whole number of at least 1. <a href="book.php">Go back</a>');
}
if ($data['leaving'] < $data['arrivals']) {
   exit('Leaving date cannot be before the arrival date. <a href="book.php">Go back</a>');
}

$stmt = mysqli_prepare($con, "INSERT INTO book_form
   (name, email, phone, address, location, guests, arrivals, leaving, card_name, card_number, exp_month, exp_year, city, state, zip, cvv)
   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, str_repeat('s', count($fields)), ...array_values($data));

if (mysqli_stmt_execute($stmt)) {
   header('Location: book_successfully.php');
   exit;
}

echo 'Something went wrong, please try again! <a href="book.php">Go back</a>';
