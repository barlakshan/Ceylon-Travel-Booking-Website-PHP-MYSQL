CREATE DATABASE IF NOT EXISTS book_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE book_db;

CREATE TABLE IF NOT EXISTS book_form (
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

CREATE TABLE IF NOT EXISTS inquiry_form (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  name     VARCHAR(100) NOT NULL,
  email    VARCHAR(150) NOT NULL,
  phone    VARCHAR(30)  NOT NULL,
  address  VARCHAR(255) NOT NULL,
  location VARCHAR(100) NOT NULL,
  message  TEXT         NOT NULL
);

CREATE TABLE IF NOT EXISTS login_form (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  user     VARCHAR(50)  NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

-- PHP sessions (used on Vercel, created automatically if missing)
CREATE TABLE IF NOT EXISTS sessions (
  id         VARCHAR(128) NOT NULL PRIMARY KEY,
  data       MEDIUMTEXT   NOT NULL,
  updated_at INT UNSIGNED NOT NULL,
  INDEX (updated_at)
);
