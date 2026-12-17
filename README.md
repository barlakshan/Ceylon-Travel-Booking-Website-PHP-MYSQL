# Ceylon Travel – Travel Booking Website (PHP & MySQL)

A travel agency website for tours in Sri Lanka, written in plain PHP and MySQL. Visitors can browse packages, book a trip and send an inquiry. Admins log in to a dashboard where they can view, add, edit and delete bookings and read inquiries.

## Features

**Public site**
- Home page with an image slider ([Swiper](https://swiperjs.com/))
- About, Packages and Contact pages
- Booking form with trip details and payment fields ([book.php](book.php) → [book_form.php](book_form.php))
- Inquiry form on the Contact page ([contact.php](contact.php) → [inqury_form.php](inqury_form.php))

**Admin panel** (`/admin.php` to log in)
- Session-based login. Every admin page is protected by [auth.php](auth.php)
- Dashboard with booking and inquiry counts and the latest bookings
- Bookings: list, view, add, edit, delete
- Inquiries: list and delete
- Logout

**Security basics already in place**
- All queries use prepared statements (`mysqli_prepare`)
- All output is escaped with the `e()` helper in [db_connection.php](db_connection.php)
- Deletes go through POST only
- Passwords can be stored as `password_hash()` hashes (plain text is still accepted for older rows; see [Admin account](#3-create-an-admin-account))

## Tech stack

- PHP 7.4+ (uses arrow functions and the `??` operator)
- MySQL / MariaDB through `mysqli`
- HTML, CSS, JavaScript
- From CDNs: Bootstrap 5.1 (admin), Font Awesome 6, Boxicons, Swiper 8

## Project structure

```
├── index.php, about.php, package.php, contact.php   # Public pages
├── book.php                 # Booking form page
├── book_form.php            # Saves a public booking
├── book_successfully.php    # Booking confirmation
├── inqury_form.php          # Saves a contact inquiry
├── admin.php                # Admin login page
├── login_form.php           # Checks login and starts the session
├── login_error.php          # Shown when login fails
├── logout.php
├── auth.php                 # Admin access guard (include on protected pages)
├── db_connection.php        # DB connection + e() escaping helper
├── message.php              # Flash message partial
├── includes/
│   ├── site.php             # Contact details + the PACKAGES list (edit packages/prices here)
│   ├── header.php, footer.php   # Shared public layout
│   ├── status_page.php      # Success / error message page
├── admin/
│   ├── header.php, footer.php   # Shared admin layout
│   ├── index.php            # Dashboard
│   ├── bookings.php         # Bookings list (with search)
│   ├── view_booking.php     # Single booking
│   ├── add_booking.php, edit_booking.php   # Booking forms (share booking_fields.php)
│   ├── save_booking.php     # Saves new and edited bookings
│   ├── inquiries.php        # Inquiries list
│   ├── profile.php          # Admin profile
│   ├── run.php              # Delete actions (POST)
│   ├── script.js, style.css
├── css/  js/  images/
```

## Getting started (XAMPP)

### 1. Get the code

Put the project folder inside XAMPP's `htdocs`:

```bash
cd C:/xampp/htdocs
git clone <repo-url> Ceylon-Travel-Booking-Website-PHP-MYSQL
```

Start **Apache** and **MySQL** from the XAMPP Control Panel.

### 2. Create the database

Import [database.sql](database.sql) in phpMyAdmin (http://localhost/phpmyadmin), or go to the **SQL** tab and run:

```sql
CREATE DATABASE IF NOT EXISTS book_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE book_db;

CREATE TABLE book_form (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  email       VARCHAR(150) NOT NULL,
  phone       VARCHAR(30)  NOT NULL,
  address     VARCHAR(255) NOT NULL,
  location    VARCHAR(100) NOT NULL,
  guests      INT          NOT NULL,
  arrivals    DATE         NOT NULL,
  leaving     DATE         NOT NULL,
  -- Payment fields: filled by the public form, left empty by admin-created bookings
  card_name   VARCHAR(100) NULL,
  card_number VARCHAR(30)  NULL,
  exp_month   VARCHAR(20)  NULL,
  exp_year    VARCHAR(10)  NULL,
  city        VARCHAR(100) NULL,
  state       VARCHAR(100) NULL,
  zip         VARCHAR(20)  NULL,
  cvv         VARCHAR(10)  NULL
);

CREATE TABLE inquiry_form (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  name     VARCHAR(100) NOT NULL,
  email    VARCHAR(150) NOT NULL,
  phone    VARCHAR(30)  NOT NULL,
  address  VARCHAR(255) NOT NULL,
  location VARCHAR(100) NOT NULL,
  message  TEXT         NOT NULL
);

CREATE TABLE login_form (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  user     VARCHAR(50)  NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);
```

> This schema was rebuilt from the queries in the code. If you already have a `book_db` dump, import that instead.

### 3. Create an admin account

Make a password hash (run this in a terminal, replacing `your-password`):

```bash
php -r "echo password_hash('your-password', PASSWORD_DEFAULT), PHP_EOL;"
```

Then add the admin user:

```sql
INSERT INTO login_form (user, password) VALUES ('admin', '<paste-the-hash-here>');
```

The login also accepts plain-text passwords for older rows. Use hashes for any new account.

### 4. Check the database settings

The connection is set in [db_connection.php](db_connection.php). It reads `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME` and `DB_SSL` from environment variables. When they are not set it uses the XAMPP defaults (`localhost`, `root`, no password, `book_db`), so nothing needs changing for a local install.

### 5. Open the site

- Website: http://localhost/Ceylon-Travel-Booking-Website-PHP-MYSQL/
- Admin login: http://localhost/Ceylon-Travel-Booking-Website-PHP-MYSQL/admin.php

## Deploying to Vercel

Vercel runs the site with the community PHP runtime ([vercel-php](https://github.com/vercel-community/php)):

- [vercel.json](vercel.json) sends every `.php` request to [api/index.php](api/index.php), which runs the requested page from the project root. CSS, JS and images are served as static files.
- PHP sessions are stored in the `sessions` table ([includes/db_session.php](includes/db_session.php)), because serverless instances don't share files.

Vercel has no MySQL of its own, so you need a hosted MySQL database (for example Aiven, TiDB Cloud or Railway):

1. Create the database and run [database.sql](database.sql) on it, then add an admin user (step 3 above).
2. In Vercel → Project → Settings → Environment Variables, add `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME`, and `DB_SSL=true` if the host requires TLS (most do). For a custom CA certificate, upload it with the project and set `DB_SSL_CA` to its path.
3. Redeploy.

## Adding a public page

Public pages share one header and footer from `includes/`:

```php
<?php
$page_title = 'My Page';     // browser tab title
$active = 'home';            // highlights a nav item: home | about | package | contact
require 'includes/header.php';
?>
<!-- page content -->
<?php require 'includes/footer.php'; ?>
```

Packages, prices, phone numbers, email and address are all in [includes/site.php](includes/site.php). The home page, packages page, booking form and dashboard read from it.

## Adding a new admin page

Pages inside `admin/` share one layout. Set two variables, then include the header and footer:

```php
<?php
$active = 'bookings';        // highlights this item in the sidebar
$page_title = 'My Page';     // shown in the tab title and top bar
require 'header.php';        // runs the auth check and opens the DB connection
?>
<!-- page content -->
<?php require 'footer.php'; ?>
```

Admin-only scripts that don't use the layout (form handlers) should start with `require '../auth.php';`.

## Known limitations

- **Card details are stored as plain text**, CVV included. That is fine for a demo but not for real payments. A live site should use a payment provider (Stripe, PayHere, etc.) and never store card numbers or CVVs.
- Forms have no CSRF tokens.
- Packages are defined in code ([includes/site.php](includes/site.php)), not in the database.
- The client reviews on the About page are placeholders. Replace them with real customer reviews.
- Social media links and the privacy policy / terms links are `#` placeholders.
- [database.sql](database.sql) holds the schema only (no data).

## Author

Developed by **barlakshan**.
