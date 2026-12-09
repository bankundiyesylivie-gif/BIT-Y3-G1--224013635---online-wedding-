CREATE DATABASE IF NOT EXISTS online_wedding CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE online_wedding;

CREATE TABLE users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(191) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('couple','vendor','admin') NOT NULL DEFAULT 'couple',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE couples (
    couple_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    groom_name VARCHAR(100) NOT NULL,
    bride_name VARCHAR(100) NOT NULL,
    wedding_date DATE NOT NULL,
    budget DECIMAL(12,2) NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    UNIQUE KEY uq_couple_user (user_id),
    CONSTRAINT fk_couple_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE vendors (
    vendor_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    service_type VARCHAR(80) NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    contact_email VARCHAR(191) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE bookings (
    booking_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    couple_id INT UNSIGNED NOT NULL,
    vendor_id INT UNSIGNED NOT NULL,
    booking_date DATE NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    status ENUM('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
    CONSTRAINT fk_booking_couple FOREIGN KEY (couple_id) REFERENCES couples(couple_id) ON DELETE CASCADE,
    CONSTRAINT fk_booking_vendor FOREIGN KEY (vendor_id) REFERENCES vendors(vendor_id) ON DELETE CASCADE,
    UNIQUE KEY uq_couple_vendor_date (couple_id, vendor_id, booking_date)
) ENGINE=InnoDB;