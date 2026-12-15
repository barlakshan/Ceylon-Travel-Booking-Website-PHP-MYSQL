<?php
require '../auth.php';
require '../db_connection.php';
?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>View Booking</title>
</head>
<body>
  
    <div class="container mt-5">


        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>View Booking Details
                            <a href="bookings.php" class="btn btn-danger float-end">BACK</a>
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
                                <div>
               
                                    <div class="mb-3">
                                        <label>Name</label>
                                        <p class="form-control">
                                            <?= e($booking['name']); ?>
                                        </p>
                                    </div>

                                    <div class="mb-3">
                                        <label>Email</label>
                                        <p class="form-control">
                                            <?= e($booking['email']); ?>
                                        </p>
                                    </div>

                                    <div class="mb-3">
                                        <label>Phone</label>
                                        <p class="form-control">
                                            <?= e($booking['phone']); ?>
                                        </p>
                                    </div>

                                    <div class="mb-3">
                                        <label>Address</label>
                                        <p class="form-control">
                                            <?= e($booking['address']); ?>
                                        </p>
                                    </div>

                                    <div class="mb-3">
                                        <label>Where To</label>
                                        <p class="form-control">
                                            <?= e($booking['location']); ?>
                                        </p>
                                    </div>

                                    <div class="mb-3">
                                        <label>how many</label>
                                        <p class="form-control">
                                            <?= e($booking['guests']); ?>
                                        </p>
                                    </div>

                                    <div class="mb-3">
                                        <label>Arrivals</label>
                                        <p class="form-control">
                                            <?= e($booking['arrivals']); ?>
                                        </p>
                                    </div>

                                    <div class="mb-3">
                                        <label>Leaving</label>
                                        <p class="form-control">
                                            <?= e($booking['leaving']); ?>
                                        </p>
                                    </div>

                                    <div class="mb-3">
                                        <a href="../edit_booking.php?id=<?= $booking_id; ?>" class="btn btn-success">Edit Booking</a>
                                    </div>

                                </div>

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