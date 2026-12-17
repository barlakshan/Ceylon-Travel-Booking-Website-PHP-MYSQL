<!-- footer section start -->
<footer class="footer">
    <div class="box-container">
        <div class="box">
            <h3>Quick links</h3>
            <a href="index.php"><i class="fas fa-angle-right"></i> Home</a>
            <a href="about.php"><i class="fas fa-angle-right"></i> About</a>
            <a href="package.php"><i class="fas fa-angle-right"></i> Packages</a>
            <a href="book.php"><i class="fas fa-angle-right"></i> Book now</a>
        </div>

        <div class="box">
            <h3>Extra links</h3>
            <a href="contact.php"><i class="fas fa-angle-right"></i> Ask questions</a>
            <a href="about.php"><i class="fas fa-angle-right"></i> About us</a>
            <a href="#"><i class="fas fa-angle-right"></i> Privacy policy</a>
            <a href="#"><i class="fas fa-angle-right"></i> Terms and conditions</a>
        </div>

        <div class="box">
            <h3>Contact info</h3>
            <a href="tel:<?= str_replace('-', '', SITE_PHONE) ?>"><i class="fas fa-phone"></i> <?= SITE_PHONE ?></a>
            <a href="tel:<?= str_replace('-', '', SITE_PHONE_2) ?>"><i class="fas fa-phone"></i> <?= SITE_PHONE_2 ?></a>
            <a href="mailto:<?= SITE_EMAIL ?>"><i class="fas fa-envelope"></i> <?= SITE_EMAIL ?></a>
            <a href="contact.php"><i class="fas fa-map"></i> <?= SITE_ADDRESS ?></a>
        </div>

        <div class="box">
            <h3>Follow us</h3>
            <a href="#"><i class="fab fa-facebook-f"></i> Facebook</a>
            <a href="#"><i class="fab fa-twitter"></i> Twitter</a>
            <a href="#"><i class="fab fa-instagram"></i> Instagram</a>
            <a href="#"><i class="fab fa-linkedin"></i> LinkedIn</a>
        </div>
    </div>
    <div class="credit">Created by <span>Nexora Lab</span> | All rights reserved &copy; <?= date('Y') ?></div>
</footer>
<!-- footer section end -->

<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
