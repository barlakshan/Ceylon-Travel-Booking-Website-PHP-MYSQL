<?php
$active = 'dashboard';
$page_title = 'Dashboard';
require 'header.php';

$count = fn($sql) => (int) mysqli_fetch_row(mysqli_query($con, $sql))[0];

$stats = [
    ['Tour Packages', count(PACKAGES), 'bx-map-alt', 'blue', '../package.php', 'View on website'],
    ['Total Bookings', $count('SELECT COUNT(*) FROM book_form'), 'bx-cart-add', 'green', 'bookings.php', 'View all bookings'],
    ['Upcoming Trips', $count('SELECT COUNT(*) FROM book_form WHERE arrivals >= CURDATE()'), 'bx-calendar-check', 'purple', 'bookings.php', 'Arriving today or later'],
    ['Inquiries', $count('SELECT COUNT(*) FROM inquiry_form'), 'bx-comment-detail', 'orange', 'inquiries.php', 'View all inquiries'],
];

$recent = mysqli_query($con, "SELECT id, name, email, location, guests, arrivals, leaving FROM book_form ORDER BY id DESC LIMIT 5");
?>
        <div class="overview-boxes">
            <?php foreach ($stats as [$label, $number, $icon, $color, $href, $link_text]): ?>
            <div class="box">
                <div class="left-side">
                    <div class="box_topic"><?= $label ?></div>
                    <div class="number"><?= $number ?></div>
                    <a href="<?= $href ?>" class="indicator"><?= $link_text ?> <i class='bx bx-right-arrow-alt'></i></a>
                </div>
                <i class='bx <?= $icon ?> cart <?= $color ?>'></i>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="second-box">
            <div class="panel recent-booking">
                <div class="panel-title">
                    <h2>Recent Bookings</h2>
                    <a href="bookings.php" class="btn btn-sm btn-outline-success">See all</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Where To</th>
                                <th>Guests</th>
                                <th>Arrivals</th>
                                <th>Leaving</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($recent) > 0): ?>
                                <?php foreach ($recent as $booking): ?>
                                <tr>
                                    <td><?= e($booking['id']) ?></td>
                                    <td>
                                        <a href="view_booking.php?id=<?= e($booking['id']) ?>"><?= e($booking['name']) ?></a>
                                        <div class="text-muted small"><?= e($booking['email']) ?></div>
                                    </td>
                                    <td><?= e($booking['location']) ?></td>
                                    <td><?= e($booking['guests']) ?></td>
                                    <td><?= e($booking['arrivals']) ?></td>
                                    <td><?= e($booking['leaving']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center text-muted py-4">No bookings yet</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="panel admin-box">
                <div class="panel-title">
                    <h2>Admin Details</h2>
                </div>
                <img src="img/profile-img.png" alt="Profile picture">
                <ul>
                    <li><span>Name</span><?= e($admin_profile['name']) ?></li>
                    <li><span>Username</span><?= e($admin_name) ?></li>
                    <li><span>Email</span><?= e($admin_profile['email']) ?></li>
                    <li><span>Role</span><?= e($admin_profile['role']) ?></li>
                </ul>
            </div>
        </div>

<?php require 'footer.php'; ?>
