-- Jaggu WebSuite - MySQL Database Schema
-- Run this script in phpMyAdmin or MySQL CLI to enable persistent registration storage.

CREATE DATABASE IF NOT EXISTS jaggu_websuite
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE jaggu_websuite;

CREATE TABLE IF NOT EXISTS registrations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  dob DATE NOT NULL,
  gender ENUM('Male', 'Female', 'Other') NOT NULL,
  email VARCHAR(150) NOT NULL,
  mobile VARCHAR(15) NOT NULL,
  address TEXT NOT NULL,
  state VARCHAR(80) NOT NULL,
  district VARCHAR(80) NOT NULL,
  pin_code CHAR(6) NOT NULL,
  qualification VARCHAR(80) NOT NULL,
  college_name VARCHAR(180) NOT NULL,
  course VARCHAR(120) NOT NULL,
  semester VARCHAR(30) NOT NULL,
  registration_date DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
