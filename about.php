<?php
$page_title = 'About us';
$active = 'about';
require 'includes/header.php';
?>

<div class="heading" style="background-image:url(images/header-bg-1.png)">
    <h1>About us</h1>
</div>

<!-- about section start -->
<section class="about">
    <div class="image">
        <img src="images/about-img.png" alt="Travellers in Sri Lanka">
    </div>

    <div class="content">
        <h3>Why choose us?</h3>
        <p>We are a travel-oriented organisation based in Sri Lanka that provides the globe with information and services for inbound tours to our splendid island.</p>
        <p>Our website is a store of information, gathered through research and experience, that has helped many visitors plan a tour that is both practical and economical. Working with professionals in the trade, our clients are always assured of a service par excellence.</p>
        <div class="icons-container">
            <div class="icons">
                <i class="fas fa-map"></i>
                <span>Top destinations</span>
            </div>
            <div class="icons">
                <i class="fas fa-hand-holding-usd"></i>
                <span>Affordable price</span>
            </div>
            <div class="icons">
                <i class="fas fa-headset"></i>
                <span>24/7 guide service</span>
            </div>
        </div>
    </div>
</section>
<!-- about section end -->

<!-- reviews section start -->
<section class="reviews">
    <h1 class="heading-title">Client reviews</h1>

    <div class="swiper reviews-slider">
        <div class="swiper-wrapper">
            <?php
            // [stars, text, name, photo]
            $reviews = [
                [5, 'We came to spend 5 days and we were very happy with Dana, who helped us a lot. We did not feel like we were living in another country. It felt like our home. Thank you Dana, we miss you!', 'John Deo', 'pic-1.png'],
                [4, 'Despite the short time to visit the most interesting areas in Sri Lanka, the arrangement of hotels and itinerary maximised the travel experience.', 'John Deo', 'pic-2.png'],
                [3, 'Yala park is incredible. To top it off we had a fantastic driver who gave us an excellent tour. When we return we will definitely use the same company!', 'John Deo', 'pic-3.png'],
            ];
            foreach ($reviews as [$stars, $text, $name, $photo]): ?>
            <div class="swiper-slide slide">
                <div class="stars" aria-label="<?= $stars ?> out of 5 stars">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="<?= $i <= $stars ? 'fas' : 'far' ?> fa-star"></i>
                    <?php endfor; ?>
                </div>
                <p><?= e($text) ?></p>
                <h3><?= e($name) ?></h3>
                <span>Traveller</span>
                <img src="images/<?= $photo ?>" alt="<?= e($name) ?>">
            </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
    </div>
</section>
<!-- reviews section end -->

<?php require 'includes/footer.php'; ?>
