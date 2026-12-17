<?php
// Shared admin layout (head, sidebar, top nav). Set before including:
//   $active     - 'dashboard' | 'bookings' | 'inquiries' | 'profile'
//   $page_title - text shown in the tab title and top bar
require __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db_connection.php';
require_once __DIR__ . '/../includes/site.php';

$nav_items = [
    'dashboard' => ['index.php', 'bx-grid-alt', 'Dashboard'],
    'bookings'  => ['bookings.php', 'bx-bookmarks', 'Bookings'],
    'inquiries' => ['inquiries.php', 'bx-conversation', 'Inquiries'],
    'profile'   => ['profile.php', 'bx-user-pin', 'Profile'],
];
$admin_name = $_SESSION['admin'];

// Details shown on the dashboard and profile page. Edit here to change them everywhere.
$admin_profile = [
    'name'    => 'Ravindu Lakshan',
    'email'   => 'ravindu.ba.lakshan@gmail.com',
    'role'    => 'Super Admin',
    'country' => 'Sri Lanka',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> | Ceylon Travel Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <!-- Loaded after Bootstrap so our styles win. -->
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body>
    <aside class="sidebar">
        <div class="logo-details">
            <i class='bx bxs-plane-alt'></i>
            <a href="index.php" class="logo">Ceylon Travel.</a>
        </div>
        <ul class="nav-links">
            <?php foreach ($nav_items as $key => [$href, $icon, $label]): ?>
            <li>
                <a href="<?= $href ?>"<?= $key === $active ? ' class="act" aria-current="page"' : '' ?> title="<?= $label ?>">
                    <i class='bx <?= $icon ?>'></i>
                    <span class="link_name"><?= $label ?></span>
                </a>
            </li>
            <?php endforeach; ?>
            <li>
                <a href="../index.php" target="_blank" title="View website">
                    <i class='bx bx-globe'></i>
                    <span class="link_name">View Website</span>
                </a>
            </li>
            <li class="log-out">
                <a href="../logout.php" onclick="lout(); return false;" title="Log out">
                    <i class='bx bx-log-out'></i>
                    <span class="link_name">Log Out</span>
                </a>
            </li>
        </ul>
    </aside>
    <section class="home-section">
        <nav>
            <div class="sidebar-button">
                <button type="button" class="sidebarBtn" aria-label="Toggle sidebar"><i class='bx bx-menu'></i></button>
                <span class="dashboard"><?= e($page_title) ?></span>
            </div>
            <form class="search-box" action="bookings.php" method="get" role="search">
                <input type="search" name="q" placeholder="Search bookings..." value="<?= e($_GET['q'] ?? '') ?>" aria-label="Search bookings">
                <button type="submit" aria-label="Search"><i class='bx bx-search'></i></button>
            </form>
            <a href="profile.php" class="profile-details">
                <i class='bx bxs-user-circle'></i>
                <span class="admin-name"><?= e($admin_name) ?></span>
            </a>
        </nav>
        <main class="home-content">
