<?php
$page_title = 'Contact us';
$active = 'contact';
require 'includes/header.php';

$sent = $_GET['sent'] ?? null;
?>

<div class="heading" style="background-image:url(images/header-bg-2.png)">
    <h1>Contact us</h1>
</div>

<!-- contact section start -->
<section class="contact">
    <div class="contact-box">
        <div class="left">
            <div class="info-box">
                <i class="fas fa-map-marker-alt"></i>
                <div class="text-info">
                    <h3>Address</h3>
                    <p><?= SITE_ADDRESS ?></p>
                </div>
            </div>
            <div class="info-box">
                <i class="fas fa-phone"></i>
                <div class="text-info">
                    <h3>Telephone</h3>
                    <p><a href="tel:<?= str_replace('-', '', SITE_PHONE) ?>"><?= SITE_PHONE ?></a></p>
                    <p><a href="tel:<?= str_replace('-', '', SITE_PHONE_2) ?>"><?= SITE_PHONE_2 ?></a></p>
                </div>
            </div>
            <div class="info-box">
                <i class="fas fa-envelope"></i>
                <div class="text-info">
                    <h3>Email</h3>
                    <p><a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></p>
                </div>
            </div>
        </div>

        <div class="right">
            <h3>Send us an inquiry</h3>
            <?php if ($sent !== null): ?>
                <p class="form-alert <?= $sent === '1' ? 'success' : 'error' ?>">
                    <?= $sent === '1' ? 'Thank you! Your inquiry has been sent.' : 'Something went wrong, please try again.' ?>
                </p>
            <?php endif; ?>
            <form action="inqury_form.php" method="post">
                <input type="text" class="field" placeholder="Your name" name="name" aria-label="Your name" required>
                <input type="email" class="field" placeholder="Your email" name="email" aria-label="Your email" required>
                <input type="tel" class="field" placeholder="Your phone number" name="phone" aria-label="Your phone number" required>
                <input type="text" class="field" placeholder="Your address" name="address" aria-label="Your address" required>
                <input type="text" class="field" placeholder="Where do you want to visit?" name="location" aria-label="Where do you want to visit?" required>
                <textarea name="message" rows="5" class="field area" placeholder="Type your message..." aria-label="Message" required></textarea>
                <button type="submit" class="btn" name="send_inquiry" value="submit">Send</button>
            </form>
        </div>
    </div>
</section>
<!-- contact section end -->

<section class="map">
    <iframe src="https://maps.google.com/maps?q=Matara%2C%20Sri%20Lanka&amp;z=13&amp;output=embed"
            title="Map of Matara, Sri Lanka"
            allowfullscreen
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
</section>

<?php require 'includes/footer.php'; ?>
