<?php
require 'auth.php';
require 'db_connection.php';
?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Edit Booking</title>
</head>
<body>
  
    <div class="container mt-5">

        <?php include('message.php'); ?>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Edit Booking
                            <a href="admin/bookings.php" class="btn btn-danger float-end">BACK</a>
                        </h4>
                    </div>
                    <div class="card-body">

                      <?php
                        if(isset($_GET['id']))
                        {
                            $booking_id = (int) $_GET['id'];
                            $stmt = mysqli_prepare($con, "SELECT * FROM book_form WHERE id = ?");
                            mysqli_stmt_bind_param($stmt, 'i', $booking_id);
                            mysqli_stmt_execute($stmt);
                            $booking = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

                            if($booking){
                                ?>
                                <form action="add_booking_form.php" method="POST">
                                    <input type="hidden" name="booking_id" value="<?= $booking_id; ?>">
               
                                    <div class="mb-3">
                                        <label>Name</label>
                                        <input type="text" name="name" value="<?= e($booking['name']); ?>" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label>Email</label>
                                        <input type="email" name="email" value="<?= e($booking['email']); ?>" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label>Phone</label>
                                        <input type="tel" name="phone" value="<?= e($booking['phone']); ?>" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label>Address</label>
                                        <input type="text" name="address" value="<?= e($booking['address']); ?>" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label>Where To</label>
                                        <input type="text" name="location" value="<?= e($booking['location']); ?>" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label>how many</label>
                                        <input type="number" min="1" name="guests" value="<?= e($booking['guests']); ?>" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label>Arrivals</label>
                                        <input type="date" name="arrivals" value="<?= e($booking['arrivals']); ?>" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label>Leaving</label>
                                        <input type="date" name="leaving" value="<?= e($booking['leaving']); ?>" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <button type="submit" name="update_booking" class="btn btn-primary">Update Booking</button>
                                    </div>

                                </form>

                                <?php
                            }
                            else{
                                echo "<h5>No booking found with this ID.</h5>";
                            }
                        }
                                ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>