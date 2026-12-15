<?php
$active = 'inquiries';
$page_title = 'Inquiries';
require 'header.php';
?>
        <!-- home comtent -->
        <div class="home-content">
        <?php include('../message.php'); ?>
        <div class="second-box">
            <div class="inq-box">
                <h4>All Inquiries</h4>
            <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>location</th>
                                    <th>messages</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $query = "SELECT * FROM inquiry_form ORDER BY id DESC";
                                    $query_run = mysqli_query($con, $query);

                                    if(mysqli_num_rows($query_run) > 0)
                                    {
                                        foreach($query_run as $inquiry)
                                        {
                                            ?>
                                            <tr>
                                                <td><?= e($inquiry['id']); ?></td>
                                                <td><?= e($inquiry['name']); ?></td>
                                                <td><?= e($inquiry['email']); ?></td>
                                                <td><?= e($inquiry['phone']); ?></td>
                                                <td><?= e($inquiry['address']); ?></td>
                                                <td><?= e($inquiry['location']); ?></td>
                                                <td><?= e($inquiry['message']); ?></td>
                                                <td>
                                                    <form action="run.php" method="POST" class="d-inline">
                                                        <button type="submit" name="delete_inquiries" onclick="return confirm('Delete this inquiry?');" value="<?= e($inquiry['id']); ?>" class="btn btn-danger btn-sm">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    else
                                    {
                                        echo '<tr><td colspan="8">No Record Found</td></tr>';
                                    }
                                ?>
                                
                            </tbody>
                        </table>
            </div>
        </div>
    </div>

<?php require 'footer.php'; ?>
