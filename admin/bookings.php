<?php
$active = 'bookings';
$page_title = 'Bookings';
require 'header.php';

// Optional search (from the top bar) over name, email, phone and package.
$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $like = '%' . $q . '%';
    $stmt = mysqli_prepare($con, "SELECT * FROM book_form
        WHERE name LIKE ? OR email LIKE ? OR phone LIKE ? OR location LIKE ?
        ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, 'ssss', $like, $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $bookings = mysqli_stmt_get_result($stmt);
} else {
    $bookings = mysqli_query($con, "SELECT * FROM book_form ORDER BY id DESC");
}
?>
        <div class="page-body">
            <?php include '../message.php'; ?>

            <div class="panel">
                <div class="panel-title">
                    <h2>
                        Booking Details
                        <?php if ($q !== ''): ?>
                            <small class="text-muted">results for "<?= e($q) ?>" (<a href="bookings.php">clear</a>)</small>
                        <?php endif; ?>
                    </h2>
                    <a href="add_booking.php" class="btn btn-success"><i class='bx bx-plus'></i> Add New Booking</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Where To</th>
                                <th>Guests</th>
                                <th>Arrivals</th>
                                <th>Leaving</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($bookings) > 0): ?>
                                <?php foreach ($bookings as $booking): ?>
                                <tr>
                                    <td><?= e($booking['id']) ?></td>
                                    <td><?= e($booking['name']) ?></td>
                                    <td><?= e($booking['email']) ?></td>
                                    <td><?= e($booking['phone']) ?></td>
                                    <td><?= e($booking['location']) ?></td>
                                    <td><?= e($booking['guests']) ?></td>
                                    <td><?= e($booking['arrivals']) ?></td>
                                    <td><?= e($booking['leaving']) ?></td>
                                    <td class="text-end text-nowrap">
                                        <a href="view_booking.php?id=<?= e($booking['id']) ?>" class="btn btn-info btn-sm text-white">View</a>
                                        <a href="edit_booking.php?id=<?= e($booking['id']) ?>" class="btn btn-success btn-sm">Edit</a>
                                        <form action="run.php" method="POST" class="d-inline">
                                            <button type="submit" name="delete_booking" onclick="return confirm('Delete this booking?');" value="<?= e($booking['id']) ?>" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="9" class="text-center text-muted py-4">No bookings found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

<?php require 'footer.php'; ?>
