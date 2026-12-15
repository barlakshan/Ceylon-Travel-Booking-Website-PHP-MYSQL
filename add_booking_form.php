<?php
require 'auth.php';
require 'db_connection.php';

function booking_fields()
{
    $data = [];
    foreach (['name', 'email', 'phone', 'address', 'location', 'guests', 'arrivals', 'leaving'] as $field) {
        $data[] = trim($_POST[$field] ?? '');
    }
    return $data;
}

if (isset($_POST['update_booking'])) {
    $data = booking_fields();
    $data[] = (int) ($_POST['booking_id'] ?? 0);

    $stmt = mysqli_prepare($con, "UPDATE book_form SET name=?, email=?, phone=?, address=?, location=?, guests=?, arrivals=?, leaving=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'ssssssssi', ...$data);

    $_SESSION['message'] = mysqli_stmt_execute($stmt) ? "Booking Updated Successfully...!" : "Booking Not Updated...!";
    header('Location: admin/bookings.php');
    exit;
}

if (isset($_POST['save_booking'])) {
    $stmt = mysqli_prepare($con, "INSERT INTO book_form (name, email, phone, address, location, guests, arrivals, leaving) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'ssssssss', ...booking_fields());

    $_SESSION['message'] = mysqli_stmt_execute($stmt) ? "Booking Created Successfully...!" : "Booking Not Created...!";
    header('Location: add_booking.php');
    exit;
}

header('Location: admin/bookings.php');
exit;
