<?php
require 'includes/status_page.php';

status_page(
    'success',
    'Booking confirmed!',
    'Thank you, your booking was created successfully. Our team will contact you soon with the details of your trip.',
    ['index.php', 'Back to home']
);
