<?php
include 'db.php';

if (!isset($_GET['id'])) {
    echo "Room ID not specified.";
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM room_detail WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$room = $result->fetch_assoc();

if (!$room) {
    echo "Room not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Room Details</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            padding: 25px;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header-section a {
            background: #007bff;
            color: #fff;
            padding: 8px 14px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }

        h1 {
            font-size: 26px;
            color: #007bff;
            margin-bottom: 10px;
        }

        .image-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 10px;
            margin-bottom: 25px;
        }

        .image-grid img {
            width: 100%;
            height:96%;
            object-fit: cover;
            border-radius: 8px;
        }

        .right-images {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .detail-box {
            background: #f8f9fa;
            border-left: 5px solid #007bff;
            padding: 15px;
            border-radius: 5px;
        }

        .detail-box strong {
            color: #333;
        }

        .status {
            font-size: 18px;
            color: green;
            margin-bottom: 10px;
        }

        .description {
            margin-top: 20px;
            padding: 15px;
            background: #e9ecef;
            border-radius: 6px;
        }

        .book-btn {
            display: block;
            width: 100%;
            padding: 14px;
            background-color: #28a745;
            color: white;
            font-size: 16px;
            text-align: center;
            border-radius: 6px;
            border: none;
            margin-top: 30px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .book-btn:hover {
            background-color: #218838;
        }

        @media (max-width: 768px) {
            .details {
                grid-template-columns: 1fr;
            }

            .image-grid {
                grid-template-columns: 1fr;
            }
        }
        #image1{
            height:100%;
        }
         nav {
  position: sticky;
  top: 0;
  z-index: 1000; /* ensures it stays above other content */
 box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}
    </style>
</head>
<body>
     <?php include 'Navbar.php';?> 


<div class="container">
    <div class="header-section">
        <h1><?= htmlspecialchars($room['owner_name']) ?>'s Room Details</h1>
        <a href="index.php">← Back to Home</a>
    </div>

    <div class="image-grid">
        <img src="<?= $room['image1'] ? $room['image1'] : 'placeholder.jpg' ?>" id="mag1"alt="Main Room Image">
        <div class="right-images">
            <img src="<?= $room['image2'] ? $room['image2'] : 'placeholder.jpg' ?>" alt="Room Image 2">
            <img src="<?= $room['image3'] ? $room['image3'] : 'placeholder.jpg' ?>" alt="Room Image 3">
        </div>
    </div>

    <?php
                     $status = $room['status'];
                if ($status == "Available") {
                    echo '<p class ="status" style="color:green;">Available</p>';
                } else {
                    echo '<p class ="status" style="color:red;">Unavailable</p>';
                }
                ?>


    <div class="details">
        <div class="detail-box">
            <p><strong>Owner:</strong> <?= htmlspecialchars($room['owner_name']) ?></p>
            <p><strong>Address:</strong> <?= htmlspecialchars($room['address']) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($room['contact_numbers']) ?></p>
            <p><strong>Rent:</strong> Rs. <?= htmlspecialchars($room['rent']) ?>/month</p>
        </div>

        <div class="detail-box">
            <p><strong>Room Type:</strong> <?= htmlspecialchars($room['room_type']) ?></p>
            <p><strong>Available For:</strong> <?= htmlspecialchars($room['available_for']) ?></p>
            <p><strong>Restrictions:</strong> <?= htmlspecialchars($room['restrictions']) ?></p>
            <p><strong>Facilities:</strong> <?= htmlspecialchars($room['facilities']) ?></p>
        </div>

        <div class="detail-box">
            <p><strong>Electricity Charge:</strong> Rs. <?= htmlspecialchars($room['electricity_charge']) ?>/unit</p>
            <p><strong>WiFi Charge:</strong> Rs. <?= htmlspecialchars($room['wifi_charge']) ?>/person</p>
            <p><strong>Other Restrictions:</strong> <?= htmlspecialchars($room['other_restrictions']) ?></p>
        </div>
    </div>

    <div class="description">
        <h3>Description</h3>
        <p><?= nl2br(htmlspecialchars($room['additional_description'])) ?></p>
    </div>

    <button class="book-btn">Book Now</button>
</div>

</body>
</html>

<?php
$conn->close();
?>
