<?php
include 'db.php';

$servername = "localhost";
$username = "root";
$password = "";
$database = "room_rent_system";

// Connect to database
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$owner_name = $_POST['owner_name'];
$contact_numbers = isset($_POST['contact_number']) ? implode(",", $_POST['contact_number']) : '';

$whatsapp_numbers = isset($_POST['whatsapp_numbers']) ?implode(",", $_POST['whatsapp_numbers']):'';
$address = $_POST['address'];
$room_type = $_POST['room_type'];
$facilities = isset($_POST['facilities']) ? implode(",", $_POST['facilities']) : '';
$extra_facilities = $_POST['extra_facilities'];
$rent = $_POST['rent'];
$wifi_charge = $_POST['wifi_charge'];
$electricity_charge = $_POST['electricity_charge'];
$other_charges = $_POST['other_charges'];
$available_for = $_POST['available_for'];
$restrictions = isset($_POST['restrictions']) ? implode(",", $_POST['restrictions']) : '';
$other_restrictions = $_POST['other_restrictions'];
$additional_description = $_POST['additional_description'];
$status = $_POST['status'];


$upload_dir = "uploads/";
$image1= $upload_dir . basename($_FILES["image1"]["name"]);
$image2 = $upload_dir . basename($_FILES["image2"]["name"]);
$image3 = $upload_dir . basename($_FILES["image3"]["name"]);




move_uploaded_file($_FILES["image1"]["tmp_name"], $image1);
move_uploaded_file($_FILES["image2"]["tmp_name"], $image2);
move_uploaded_file($_FILES["image3"]["tmp_name"], $image3);


$stmt = $conn->prepare("INSERT INTO room_detail (
    owner_name, contact_numbers, whatsapp_numbers, address,
    room_type, facilities, extra_facilities, rent,
    wifi_charge, electricity_charge, other_charges,
    available_for, restrictions, other_restrictions,
    additional_description, image1, image2, image3,status
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?,?,?,? )");

if ($stmt === false) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("sssssssssssssssssss",
    $owner_name, $contact_numbers, $whatsapp_numbers, $address,
    $room_type, $facilities, $extra_facilities, $rent,
    $wifi_charge, $electricity_charge, $other_charges,
    $available_for, $restrictions, $other_restrictions,
    $additional_description, $image1, $image2, $image3,$status
);

if ($stmt->execute()) {
    echo "Room details submitted successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
header("Location: main.php");
exit();
?>
