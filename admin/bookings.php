<?php
$active = 'bookings';
$page_title = 'Bookings';
require 'header.php';
?>
        <!-- home comtent -->
        <div class="home-content">
        <div class="second-box">
        <div class="container mt-5">

        <?php include('../message.php'); ?>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Booking Details
                            <a href="../add_booking.php" class="btn btn-primary float-end">Add New Booking</a>
                        </h4>
                    </div>
                    <div class="card-body">

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <!-- <th>Address</th> -->
                                    <th>Where To</th>
                                    <th>Guests</th>
                                    <th>Arrivals</th>
                                    <th>Leaving</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $query = "SELECT * FROM book_form ORDER BY id DESC";
                                    $query_run = mysqli_query($con, $query);

                                    if(mysqli_num_rows($query_run) > 0)
                                    {
                                        foreach($query_run as $booking)
                                        {
                                            ?>
                                            <tr>
                                                <td><?= e($booking['id']); ?></td>
                                                <td><?= e($booking['name']); ?></td>
                                                <td><?= e($booking['email']); ?></td>
                                                <td><?= e($booking['phone']); ?></td>
                                               
                                                <td><?= e($booking['location']); ?></td>
                                                <td><?= e($booking['guests']); ?></td>
                                                <td><?= e($booking['arrivals']); ?></td>
                                                <td><?= e($booking['leaving']); ?></td>
                                                <td>
                                                    <a href="view_booking.php?id=<?= e($booking['id']); ?>" class="btn btn-info btn-sm">View</a>
                                                    <a href="../edit_booking.php?id=<?= e($booking['id']); ?>" class="btn btn-success btn-sm">Edit</a>
                                                    <form action="run.php" method="POST" class="d-inline">
                                                        <button type="submit" name="delete_booking" onclick="return confirm('Delete this booking?');" value="<?= e($booking['id']); ?>" class="btn btn-danger btn-sm">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    else
                                    {
                                        echo '<tr><td colspan="9">No Record Found</td></tr>';
                                    }
                                ?>
                                
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
        </div>
        </div>

<?php require 'footer.php'; ?>
