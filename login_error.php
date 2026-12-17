<?php
require 'includes/status_page.php';

status_page(
    'error',
    'Login failed',
    'You have entered an incorrect username or password.',
    ['admin.php', 'Try again']
);
