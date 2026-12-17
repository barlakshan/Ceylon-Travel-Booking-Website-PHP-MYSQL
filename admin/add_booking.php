<?php
$active = 'bookings';
$page_title = 'Add Booking';
require 'header.php';

$booking = [];
?>
        <div class="page-body">
            <?php include '../message.php'; ?>

            <div class="panel">
                <div class="panel-title">
                    <h2>Add New Booking</h2>
                    <a href="bookings.php" class="btn btn-outline-secondary"><i class='bx bx-arrow-back'></i> Back</a>
                </div>
                <form action="save_booking.php" method="POST">
                    <?php require 'booking_fields.php'; ?>
                    <div class="mt-4">
                        <button type="submit" name="save_booking" class="btn btn-success">Save Booking</button>
                    </div>
                </form>
            </div>
        </div>

<?php require 'footer.php'; ?>
