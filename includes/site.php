<?php
// Site-wide data shared by the public pages, the booking form and the admin dashboard.

const SITE_NAME    = 'Ceylon Travel';
const SITE_EMAIL   = 'info@ceylontravel.lk';
const SITE_PHONE   = '+94-767-727-839';
const SITE_PHONE_2 = '+11-333-255-666';
const SITE_ADDRESS = 'Ceylon Travel, Kings Road, Matara, Sri Lanka';

/** Tour packages: name => [image, description, price in USD]. */
const PACKAGES = [
    'Adventure & Tour Package' => ['img-1.jpg',  'Adventure tours in Sri Lanka are a niche type of tourism that may require special skills and physical exertion!', 399.99],
    'Family & Tour Package'    => ['img-2.jpg',  'A family holiday to Sri Lanka is a wonderful choice and a fantastic learning experience for kids!', 279.99],
    'Hot Air Balloon Ride'     => ['img-3.jpg',  'Come along and embark on an unforgettable hot air balloon ride over Sri Lanka!', 599.99],
    'Luxury & Tour Package'    => ['img-4.jpg',  'Sri Lanka is a truly luxurious holiday destination that offers everything to travellers!', 639.99],
    'Day Tour of Colombo'      => ['img-5.jpg',  'Colombo is the bustling capital city of Sri Lanka and a hub for visiting the beaches in the south of the island!', 329.99],
    'Yala National Park'       => ['img-6.jpg',  'Have you ever been on a safari in a jungle ruled by leopards? Yala National Park is your answer!', 549.99],
    'Honeymoon Holiday'        => ['img-7.jpg',  'Spend your honeymoon in beautiful, natural scenic places planned around your interests!', 599.99],
    'Ayurveda Wellness Tour'   => ['img-8.jpg',  'Ayurveda massages and therapies at specialised hotels and spas, based on age-old formulas passed down by traditional Sri Lankan Ayurvedic families.', 550.99],
    'Sri Lanka Cycling Tour'   => ['img-9.jpg',  'World-class biking trails covering mountains, valleys, tropical rain forests, reservoirs, ancient cities, beaches and remote villages!', 499.99],
    'Tea Trails Tour'          => ['img-10.jpg', 'Visit the most important locations for tea production in Sri Lanka!', 599.99],
    'Whale Watching Day Tour'  => ['img-11.jpg', 'Sri Lanka is one of the best destinations in Asia for watching sperm whales and blue whales!', 850.99],
    'Sri Lanka Dive & Tour'    => ['img-12.jpg', 'Surrounded by the warm waters of the Indian Ocean, Sri Lanka offers exceptional diving at Beruwela!', 739.99],
];

if (!function_exists('e')) {
    /** Escape a value for safe output inside HTML. */
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

/** Render one package card (used on the home and packages pages). */
function package_card($name, array $package)
{
    [$image, $description, $price] = $package;
    ?>
        <div class="box">
            <div class="image">
                <img src="images/<?= e($image) ?>" alt="<?= e($name) ?>" loading="lazy">
            </div>
            <div class="content">
                <h3><?= e($name) ?></h3>
                <p><?= e($description) ?></p>
                <div class="price">$<?= number_format($price, 2) ?> <span>/ person</span></div>
                <a href="book.php?package=<?= urlencode($name) ?>" class="btn">Book now</a>
            </div>
        </div>
    <?php
}
