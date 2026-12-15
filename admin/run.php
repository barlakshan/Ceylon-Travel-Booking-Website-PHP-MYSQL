<?php
require '../auth.php';
require '../db_connection.php';

// Delete a row by id and redirect back with a flash message.
function delete_row($con, $table, $id, $label, $redirect)
{
    $stmt = mysqli_prepare($con, "DELETE FROM $table WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);

    $_SESSION['message'] = mysqli_stmt_execute($stmt)
        ? "$label Deleted Successfully...!"
        : "$label Not Deleted";
    header('Location: ' . $redirect);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_booking'])) {
        delete_row($con, 'book_form', (int) $_POST['delete_booking'], 'Booking', 'bookings.php');
    }
    if (isset($_POST['delete_inquiries'])) {
        delete_row($con, 'inquiry_form', (int) $_POST['delete_inquiries'], 'Inquiry', 'inquiries.php');
    }
}

header('Location: index.php');
exit;
