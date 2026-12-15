<?php
$servername = "localhost";
$username = "root";
$password = ""; // Update if your MySQL password is different

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS room_rent_system";
if ($conn->query($sql) === TRUE) {
   
} else {
    echo "Error creating database: " . $conn->error;
}

// Select database
$conn->select_db("room_rent_system");

// Create table
$sql = "CREATE TABLE IF NOT EXISTS room_detail (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    owner_name VARCHAR(100),
    contact_numbers TEXT,
    whatsapp_numbers TEXT,
    address TEXT,
    room_type VARCHAR(50),
    facilities TEXT,
    extra_facilities TEXT,
    rent VARCHAR(50),
    wifi_charge VARCHAR(50),
    electricity_charge VARCHAR(50),
    other_charges TEXT,
    available_for VARCHAR(50),
    restrictions TEXT,
    other_restrictions TEXT,
    additional_description TEXT,
    image1 VARCHAR(255),
    image2 VARCHAR(255),
    image3 VARCHAR(255),
    status varchar(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";





?>
