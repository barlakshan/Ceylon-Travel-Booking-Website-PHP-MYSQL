<?php
// Shared admin layout (head, sidebar, top nav). Set before including:
//   $active     - 'dashboard' | 'bookings' | 'inquiries' | 'profile'
//   $page_title - text shown in the top nav
require __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db_connection.php';

$nav_items = [
    'dashboard' => ['index.php', 'bx-grid-alt', 'Dashboard'],
    'bookings'  => ['bookings.php', 'bx-bookmarks', 'Bookings'],
    'inquiries' => ['inquiries.php', 'bx-conversation', 'Inquiries'],
    'profile'   => ['profile.php', 'bx-user-pin', 'Profile'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> | Ceylon Travel Admin</title>
    <!-- Boxicons CSS -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="style.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="sidebar">
        <div class="logo-details">
            <a href="index.php" class="logo">Ceylon Travel.</a>
        </div>
        <ul class="nav-links">
            <?php foreach ($nav_items as $key => [$href, $icon, $label]): ?>
            <li>
                <a href="<?= $href ?>"<?= $key === $active ? ' class="act"' : '' ?>>
                <i class='bx <?= $icon ?>'></i>
                    <span class="link_name"><?= $label ?></span>
                </a>
            </li>
            <?php endforeach; ?>
            <li>
                <a href="#" onclick="lout(); return false;">
                <i class='bx bx-log-out'></i>
                    <span class="link_name">Log Out</span>
                </a>
            </li>
        </ul>
    </div>
    <section class="home-section">
        <nav>
            <div class="sidebar-button">
                <i class='bx bx-menu sidebarBtn'></i>
                <span class="dashboard"><?= e($page_title) ?></span>
            </div>
            <div class="search-box">
                <input type="text" placeholder="Search...">
                <i class='bx bx-search-alt-2' ></i>
            </div>
            <div class="profile-details">
                <i class='bx bxs-user-circle'></i>
                <span class="admin-name">Lakshan</span>
                <i class='bx bx-chevron-down'></i>
            </div>
        </nav>
