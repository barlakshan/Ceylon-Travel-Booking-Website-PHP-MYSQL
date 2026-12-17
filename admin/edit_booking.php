<?php
$active = 'bookings';
$page_title = 'Edit Booking';
require 'header.php';

$booking_id = (int) ($_GET['id'] ?? 0);
$stmt = mysqli_prepare($con, "SELECT * FROM book_form WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $booking_id);
mysqli_stmt_execute($stmt);
$booking = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
        <div class="page-body">
            <?php include '../message.php'; ?>

            <div class="panel">
                <div class="panel-title">
                    <h2>Edit Booking <?= $booking ? '#' . $booking_id : '' ?></h2>
                    <a href="bookings.php" class="btn btn-outline-secondary"><i class='bx bx-arrow-back'></i> Back</a>
                </div>

                <?php if ($booking): ?>
                    <form action="save_booking.php" method="POST">
                        <input type="hidden" name="booking_id" value="<?= $booking_id ?>">
                        <?php require 'booking_fields.php'; ?>
                        <div class="mt-4">
                            <button type="submit" name="update_booking" class="btn btn-success">Update Booking</button>
                            <a href="view_booking.php?id=<?= $booking_id ?>" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                <?php else: ?>
                    <p class="text-muted mb-0">No booking found with this ID.</p>
                <?php endif; ?>
            </div>
        </div>

<?php require 'footer.php'; ?>
