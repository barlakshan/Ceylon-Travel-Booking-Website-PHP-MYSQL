<?php
// Saves bookings from add_booking.php (save_booking) and edit_booking.php (update_booking).
require '../auth.php';
require '../db_connection.php';

function booking_fields()
{
    $data = [];
    foreach (['name', 'email', 'phone', 'address', 'location', 'guests', 'arrivals', 'leaving'] as $field) {
        $data[] = trim($_POST[$field] ?? '');
    }
    return $data;
}

if (isset($_POST['update_booking'])) {
    $id = (int) ($_POST['booking_id'] ?? 0);
    $data = booking_fields();
    $data[] = $id;

    $stmt = mysqli_prepare($con, "UPDATE book_form SET name=?, email=?, phone=?, address=?, location=?, guests=?, arrivals=?, leaving=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'ssssssssi', ...$data);

    $_SESSION['message'] = mysqli_stmt_execute($stmt) ? "Booking #$id updated successfully." : "Booking #$id was not updated.";
    header('Location: bookings.php');
    exit;
}

if (isset($_POST['save_booking'])) {
    $stmt = mysqli_prepare($con, "INSERT INTO book_form (name, email, phone, address, location, guests, arrivals, leaving) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'ssssssss', ...booking_fields());

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['message'] = 'Booking created successfully.';
        header('Location: bookings.php');
    } else {
        $_SESSION['message'] = 'Booking was not created.';
        header('Location: add_booking.php');
    }
    exit;
}

header('Location: bookings.php');
exit;
