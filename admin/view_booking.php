<?php
$active = 'bookings';
$page_title = 'View Booking';
require 'header.php';

$booking_id = (int) ($_GET['id'] ?? 0);
$stmt = mysqli_prepare($con, "SELECT * FROM book_form WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $booking_id);
mysqli_stmt_execute($stmt);
$booking = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$details = [
    'name'     => 'Name',
    'email'    => 'Email',
    'phone'    => 'Phone',
    'address'  => 'Address',
    'city'     => 'City',
    'state'    => 'State',
    'zip'      => 'Zip Code',
    'location' => 'Where To',
    'guests'   => 'Guests',
    'arrivals' => 'Arrivals',
    'leaving'  => 'Leaving',
];
?>
        <div class="page-body">
            <div class="panel">
                <div class="panel-title">
                    <h2>Booking <?= $booking ? '#' . $booking_id : '' ?></h2>
                    <a href="bookings.php" class="btn btn-outline-secondary"><i class='bx bx-arrow-back'></i> Back</a>
                </div>

                <?php if ($booking): ?>
                    <dl class="row booking-details mb-0">
                        <?php foreach ($details as $key => $label): ?>
                            <dt class="col-sm-3"><?= $label ?></dt>
                            <dd class="col-sm-9"><?= ($booking[$key] ?? '') !== '' ? e($booking[$key]) : '<span class="text-muted">-</span>' ?></dd>
                        <?php endforeach; ?>
                    </dl>
                    <div class="mt-4">
                        <a href="edit_booking.php?id=<?= $booking_id ?>" class="btn btn-success">Edit Booking</a>
                        <form action="run.php" method="POST" class="d-inline">
                            <button type="submit" name="delete_booking" value="<?= $booking_id ?>" onclick="return confirm('Delete this booking?');" class="btn btn-outline-danger">Delete</button>
                        </form>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">No booking found with this ID.</p>
                <?php endif; ?>
            </div>
        </div>

<?php require 'footer.php'; ?>
