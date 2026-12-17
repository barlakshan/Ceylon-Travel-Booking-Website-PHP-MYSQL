<?php
$page_title = 'Home';
$active = 'home';
require 'includes/header.php';
?>

<!-- Home section start -->
<section class="home">
    <div class="swiper home-slider">
        <div class="swiper-wrapper">
            <?php
            $slides = [
                ['home-slide-1.jpg', 'Travel around Sri Lanka'],
                ['home-slide-2.jpg', 'Discover new places'],
                ['home-slide-3.jpg', 'Make your tour worthwhile'],
            ];
            foreach ($slides as [$image, $title]): ?>
            <div class="swiper-slide slide" style="background-image:url(images/<?= $image ?>)">
                <div class="content">
                    <span>Explore, discover, travel</span>
                    <h3><?= $title ?></h3>
                    <a href="package.php" class="btn">Discover more</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</section>
<!-- Home section end -->

<!-- Quick booking search start -->
<section class="travel-search">
    <form action="book.php" method="get" class="search-form">
        <div class="search-head">
            <h2>Plan your trip</h2>
            <p>Pick a package and your dates. We'll take care of the rest.</p>
        </div>

        <div class="search-fields">
            <div class="search-field field-package">
                <label for="search-package">Where to</label>
                <div class="input-icon">
                    <i class="fas fa-map-marker-alt"></i>
                    <select id="search-package" name="package" required>
                        <option value="" disabled selected>Choose a package</option>
                        <?php foreach (PACKAGES as $name => $_): ?>
                            <option value="<?= e($name) ?>"><?= e($name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="search-field">
                <label for="search-arrivals">Arrival</label>
                <div class="input-icon">
                    <i class="fas fa-plane-arrival"></i>
                    <input type="date" id="search-arrivals" name="arrivals" min="<?= date('Y-m-d') ?>">
                </div>
            </div>
            <div class="search-field">
                <label for="search-leaving">Leaving</label>
                <div class="input-icon">
                    <i class="fas fa-plane-departure"></i>
                    <input type="date" id="search-leaving" name="leaving" min="<?= date('Y-m-d') ?>">
                </div>
            </div>
            <div class="search-field field-guests">
                <label for="search-guests">Guests</label>
                <div class="input-icon">
                    <i class="fas fa-user-friends"></i>
                    <input type="number" id="search-guests" name="guests" min="1" max="50" value="2">
                </div>
            </div>
            <button type="submit" class="search-btn"><i class="fas fa-search"></i> Find my trip</button>
        </div>
    </form>
</section>
<!-- Quick booking search end -->

<!-- home about section start -->
<section class="home-about">
    <div class="image">
        <img src="images/about-img.webp" alt="Sri Lanka landscape">
    </div>

    <div class="content">
        <h3>About us</h3>
        <p>Sri Lanka is one of the leading romantic destinations in the whole world. The land of serendipity brings spiritual tranquility and a chance to rediscover oneself. Known for its enchanting ancient ruins, endless soft-sanded beaches, imposing mountains, colourful festivals, tempting water sports, dense wildlife, diverse ethnic groups and warm hospitality from the local residents, Sri Lanka is bound to make you come back again. We bring all of this right to your fingertips so that you can discover the serene island for yourself.</p>
        <a href="about.php" class="btn">Read more</a>
    </div>
</section>
<!-- home about section end -->

<!-- home packages section start -->
<section class="home-packages">
    <h1 class="heading-title">Our packages</h1>

    <div class="box-container">
        <?php foreach (array_slice(PACKAGES, 0, 3, true) as $name => $package) {
            package_card($name, $package);
        } ?>
    </div>

    <div class="load-more"><a href="package.php" class="btn">View all packages</a></div>
</section>
<!-- home packages section end -->

<!-- home offer section start -->
<section class="home-offer">
    <div class="content">
        <h3>Up to 50% off</h3>
        <p>Welcome to all of you who joined hands with us! Book your next Sri Lankan adventure today.</p>
        <a href="book.php" class="btn">Book now</a>
    </div>
</section>
<!-- home offer section end -->

<?php require 'includes/footer.php'; ?>
