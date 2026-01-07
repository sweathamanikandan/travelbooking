-- Database: travelmanagement
CREATE DATABASE IF NOT EXISTS travelmanagement;
USE travelmanagement;

-- Admin Table
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

INSERT INTO admin (username, password)
VALUES ('admin', 'admin123');

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255)
);

-- Packages Table
CREATE TABLE packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    package_name VARCHAR(150),
    description TEXT,
    price INT
);

INSERT INTO packages (package_name, description, price) VALUES
('Goa Trip', '3 Days beach tour', 12000),
('Ooty Tour', 'Hill station trip', 10000),
('Kerala Tour', 'Backwaters & nature', 15000);

-- Enquiries Table
CREATE TABLE enquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100),
    email VARCHAR(100),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
