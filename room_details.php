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
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 20px;
        }

        .image-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 10px;
          
        }

        .image-grid img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            border-radius: 5px;
        }

        .right-images {
            display: flex;
            flex-direction:column;
            gap: 5px;
            height:100px:

        }

        h2 {
            margin-top: 20px;
            color: #007bff;
        }

        p {
            margin: 5px 0;
            color: #333;
            font-size: 16px;
        }

        

        .book-btn {
            display: block;
            margin: 30px auto 0;
            padding: 12px 25px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        .book-btn:hover {
            background-color: #218838;
        }
        #btn{
      background-color:green;
      color:white;
      text-decoration: none;
      border-radius: 5px;
      padding:5px;
      
    }
    #status{
        color:black;
        font-size:20px;
    }
    #Available{
        color:green;
        font-size:20px;
    }
   #image{
    width:100%

   }
   @media (max-width: 615px) {
  .image-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            h1 {
               white-space: normal;     
                
}
          
        }
    }
     @media (max-width: 470px) {
        .image-grid {
            display: grid;
            grid-template-columns: 0fr 1fr;
            gap: 10px;
            h1 {
               white-space: normal;     
            }
 
        }
    }
    </style>
</head>
   
<body>
<div class="container">
     <a id="btn" href="index.php">Go to home page</a>
    
    <h1><strong><?=$room['owner_name']?>'s</strong> Room Details</h1>
    <div class="image-grid">
        <img src="<?= $room['image1'] ? $room['image1'] : 'placeholder.jpg' ?>" alt="Room Image 1">
        <div class="right-images">
            <img src="<?= $room['image2'] ? $room['image2'] : 'placeholder.jpg' ?> " id="image3" alt="Room Image 2">
            <img src="<?= $room['image3'] ? $room['image3'] : 'placeholder.jpg' ?>" alt="Room Image 3">
        </div>
    </div>

    <div class="details">
         <p id="Available"><strong id="status">Room Status:</strong> <?= $room['status'] ?></p>
        <h2> <strong>Owner <?= $room['owner_name'] ?></strong></h2>
        <p><strong>Address:</strong> <?= $room['address'] ?></p>
        <p><strong>Phone:</strong> <?= $room['contact_numbers'] ?></p>
         <p><strong>Rent:</strong> <?= $room['rent'] ?>/month</p>
        <p><strong>Wifi Charge:</strong> Rs. <?= $room['wifi_charge'] ?> /person</p>
         <p><strong>Electricity Charge:</strong> Rs. <?= $room['electricity_charge'] ?> /unit</p>

        <p><strong>Room Type:</strong> <?= $room['room_type'] ?></p>
        <p><strong>Available for:</strong> <?= $room['available_for'] ?></p>
        <p><strong>Restrictions:</strong> <?= $room['restrictions'] ?></p>
        <p><strong>Facilities:</strong> <?= $room['facilities'] ?></p>
        <p><strong></strong> <?= $room['other_restrictions'] ?></p>
         
        <p><strong>Description:</strong> <?= $room['additional_description'] ?></p>
    </div>

    <button class="book-btn">Book Now</button>
</div>

</body>
</html>

<?php
$conn->close();
?>
