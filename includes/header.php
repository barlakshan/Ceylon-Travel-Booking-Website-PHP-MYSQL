<?php
// Public page header. Set before including:
//   $page_title - text for the browser tab
//   $active     - 'home' | 'about' | 'package' | 'contact' (highlights the nav item)
require_once __DIR__ . '/site.php';

$active = $active ?? '';
$nav_items = [
    'home'    => ['index.php', 'Home'],
    'about'   => ['about.php', 'About'],
    'package' => ['package.php', 'Packages'],
    'contact' => ['contact.php', 'Contact'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Ceylon Travel: tour packages and holidays around Sri Lanka.">
    <title><?= e($page_title) ?> | <?= SITE_NAME ?></title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Header section start -->
<div class="top-header">
    <div class="top-left">
        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="#" aria-label="LinkedIn" class="divider"><i class="fab fa-linkedin"></i></a>
        <a href="mailto:<?= SITE_EMAIL ?>" class="hide-sm"><i class="fas fa-envelope"></i> <?= SITE_EMAIL ?></a>
    </div>
    <div class="top-right">
        <a href="tel:<?= str_replace('-', '', SITE_PHONE) ?>" class="divider"><i class="fas fa-phone"></i> <?= SITE_PHONE ?></a>
        <a href="admin.php" class="login-link"><i class="fas fa-user"></i> Admin login</a>
    </div>
</div>

<header class="header">
    <a href="index.php" class="logo"><?= SITE_NAME ?>.</a>

    <nav class="navbar">
        <?php foreach ($nav_items as $key => [$href, $label]): ?>
            <a href="<?= $href ?>"<?= $key === $active ? ' class="active" aria-current="page"' : '' ?>><?= $label ?></a>
        <?php endforeach; ?>
        <a href="book.php" class="nav-book">Book now</a>
    </nav>

    <button id="menu-btn" class="fas fa-bars" aria-label="Toggle menu"></button>
</header>
<!-- Header section end -->
