<?php

$con = mysqli_connect("localhost", "root", "", "book_db");

if (!$con) {
    die('Connection Failed: ' . mysqli_connect_error());
}

mysqli_set_charset($con, 'utf8mb4');

/** Escape a value for safe output inside HTML. */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
