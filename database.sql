CREATE DATABASE qrforge_db;
USE qrforge_db;

CREATE TABLE qrcodes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    qr_type VARCHAR(50),
    qr_data TEXT,
    qr_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);