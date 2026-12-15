<?php
$active = 'dashboard';
$page_title = 'Dashboard';
require 'header.php';

$count = fn($table) => (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM $table"))[0];
?>
        <!-- home comtent -->
        <div class="home-content">
            <div class="overview-boxes">
                <div class="box">
                    <div class="left-side">
                        <div class="boxt_topic">Packages List</div>
                        <div class="number">12</div>
                        <div class="indicator">
                        <i class='bx bxs-up-arrow-alt'></i>
                        <span class="text">Up From Yesterday</span>
                        </div>
                    </div>
                    <i class='bx bx-cart cart'></i>
                </div>
                <div class="box">
                    <div class="left-side">
                        <div class="boxt_topic">Bookings List</div>
                        <div class="number"><?= $count('book_form') ?></div>
                        <div class="indicator">
                        <i class='bx bxs-up-arrow-alt'></i>
                        <span class="text">Up From Yesterday</span>
                        </div>
                    </div>
                    <i class='bx bx-cart-add cart two'></i>
                </div>
                <div class="box">
                    <div class="left-side">
                        <div class="boxt_topic">Inquiry</div>
                        <div class="number"><?= $count('inquiry_form') ?></div>
                        <div class="indicator">
                        <i class='bx bxs-up-arrow-alt'></i>
                        <span class="text">Up From Yesterday</span>
                        </div>
                    </div>
                    <i class='bx bx-comment-add cart three'></i>
                </div>
            </div>
        </div>
        <div class="second-box">
            <div class="recent-bookig box" style="
                        margin:1rem;
                        padding: 15px 15px;
                        background: #fff;
                        height: auto;
                        border-radius: 6px;
                    ">
                    <p>Recent Bookings</p>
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
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $query = "SELECT * FROM book_form ORDER BY id DESC LIMIT 4";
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
            <div class="admin-box">
                <div class="admin_name">
                    <p>Admin Details</p>
                </div>
                <ul>
                    <li><img src="img/profile-img.png" alt=""></li>
                    <li><span>Name:</span>Ravindu Lakshan</li>
                    <li><span>Email:</span>ravindu.ba.lakshan@gmail.com</li>
                    <li><span>Age:</span>24's Old</li>
                    <li><span>Dastination:</span>Super Admin</li>
                </ul>
            </div>
        </div>

<?php require 'footer.php'; ?>
