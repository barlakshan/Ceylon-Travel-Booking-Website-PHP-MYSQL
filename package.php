<?php
$page_title = 'Packages';
$active = 'package';
require 'includes/header.php';
?>

<div class="heading" style="background-image:url(images/header-bg-2.png)">
    <h1>Packages</h1>
</div>

<!-- packages section start -->
<section class="packages">
    <h1 class="heading-title">Top destinations</h1>

    <div class="box-container">
        <?php foreach (PACKAGES as $name => $package) {
            package_card($name, $package);
        } ?>
    </div>

    <div class="load-more"><button type="button" class="btn">Load more</button></div>
</section>
<!-- packages section end -->

<?php require 'includes/footer.php'; ?>
