CREATE DATABASE IF NOT EXISTS room_rent_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE room_rent_system;
CREATE TABLE IF NOT EXISTS room_detail (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 owner_name VARCHAR(100) NOT NULL,
 contact_numbers TEXT NOT NULL,
 whatsapp_numbers TEXT,
 address TEXT NOT NULL,
 room_type VARCHAR(100) NOT NULL,
 facilities TEXT,
 extra_facilities TEXT,
 rent DECIMAL(12,2) NOT NULL,
 wifi_charge VARCHAR(50),
 electricity_charge VARCHAR(50),
 other_charges TEXT,
 available_for TEXT,
 restrictions TEXT,
 other_restrictions TEXT,
 additional_description TEXT,
 image1 VARCHAR(255) NOT NULL,
 image2 VARCHAR(255) NOT NULL,
 image3 VARCHAR(255) NOT NULL,
 status ENUM('Available','Unavailable') NOT NULL DEFAULT 'Available',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_room_status(status),
 INDEX idx_room_type(room_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;