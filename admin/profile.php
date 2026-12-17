<?php
$active = 'profile';
$page_title = 'Profile';
require 'header.php';
?>
        <div class="page-body">
            <div class="panel profile-card">
                <img src="img/profile-img.png" alt="Profile picture">
                <div>
                    <h2><?= e($admin_profile['name']) ?></h2>
                    <p class="text-muted mb-3"><?= e($admin_profile['role']) ?></p>
                    <ul class="profile-list">
                        <li><i class='bx bx-user'></i><span>Username</span><?= e($admin_name) ?></li>
                        <li><i class='bx bx-envelope'></i><span>Email</span><?= e($admin_profile['email']) ?></li>
                        <li><i class='bx bx-map'></i><span>Country</span><?= e($admin_profile['country']) ?></li>
                    </ul>
                </div>
            </div>
        </div>

<?php require 'footer.php'; ?>
