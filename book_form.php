<?php
require 'db_connection.php';
require 'includes/status_page.php';

if (!isset($_POST['send'])) {
   header('Location: book.php');
   exit;
}

/** Show the error page with a link back to the form. */
function booking_error($message)
{
   status_page('error', 'Booking not completed', $message, ['javascript:history.back()', 'Go back']);
}

$fields = ['name', 'email', 'phone', 'address', 'location', 'guests', 'arrivals', 'leaving',
           'card_name', 'card_number', 'exp_month', 'exp_year', 'city', 'state', 'zip', 'cvv'];

$data = [];
foreach ($fields as $field) {
   $data[$field] = trim($_POST[$field] ?? '');
   if ($data[$field] === '') {
      booking_error('Please fill in all fields.');
   }
}

if (!isset(PACKAGES[$data['location']])) {
   booking_error('Please choose a tour package from the list.');
}
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
   booking_error('Please enter a valid email address.');
}
if (!ctype_digit($data['guests']) || (int) $data['guests'] < 1) {
   booking_error('Number of guests must be a whole number of at least 1.');
}
if ($data['leaving'] < $data['arrivals']) {
   booking_error('Leaving date cannot be before the arrival date.');
}

$stmt = mysqli_prepare($con, "INSERT INTO book_form
   (name, email, phone, address, location, guests, arrivals, leaving, card_name, card_number, exp_month, exp_year, city, state, zip, cvv)
   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, str_repeat('s', count($fields)), ...array_values($data));

if (mysqli_stmt_execute($stmt)) {
   header('Location: book_successfully.php');
   exit;
}

booking_error('Something went wrong, please try again.');
