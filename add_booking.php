<?php
    require 'auth.php';
    require 'db_connection.php';
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Add New Booking</title>
  </head>
  <body>
    
  <section>
        <div class="container mt-5 mb-5">

<?php include('message.php'); ?>

<div class="row">
<div class="col-md-12">
    <div class="card">
        <div class="card-header">
            <h4>Add New Booking
                <a href="admin/bookings.php" class="btn btn-danger float-end">BACK</a>
            </h4>
        </div>
        <div class="card-body">
            <form action="add_booking_form.php" method="POST">
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Phone</label>
                    <input type="tel" name="phone" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Address</label>
                    <input type="text" name="address" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Where To</label>
                    <input type="text" name="location" class="form-control">
                </div>

                <div class="mb-3">
                    <label>how many</label>
                    <input type="number" min="1" name="guests" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Arrivals</label>
                    <input type="date" name="arrivals" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Leaving</label>
                    <input type="date" name="leaving" class="form-control">
                </div>

                <div class="mb-3">
                    <button type="submit" name="save_booking" class="btn btn-primary">Save Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>

        </div>
  </section>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>