<?php
require_once __DIR__ . '/site.php';

/**
 * Print a small full-page message (success or error) and stop.
 * $type is 'success' or 'error'; $button is [href, label].
 */
function status_page($type, $title, $message, array $button)
{
    $image = $type === 'success' ? 'booking-succ.png' : 'booking-error.png';
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> | <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="status-body">
    <main class="status-card <?= $type ?>">
        <img src="images/<?= $image ?>" alt="">
        <h1><?= e($title) ?></h1>
        <p><?= e($message) ?></p>
        <a href="<?= e($button[0]) ?>" class="btn"><?= e($button[1]) ?></a>
    </main>
</body>
</html>
    <?php
    exit;
}
