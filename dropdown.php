<?php
include 'db.php';

$query = "SELECT * FROM room_detail WHERE 1=1";

// Apply filters if selected
if (!empty($_GET['room_type'])) {
    $room_type = $_GET['room_type'];
    $query .= " AND room_type = '$room_type'";
}

if (!empty($_GET['status'])) {
    $status = $_GET['status'];
    $query .= " AND status = '$status'";
}

if (!empty($_GET['address'])) {
    $address = $_GET['address'];
    $query .= " AND address = '$address'";
}

if (!empty($_GET['price'])) {
    $price_range = $_GET['price'];
    if ($price_range == "low") {
        $query .= " AND rent < 5000";
    } elseif ($price_range == "medium") {
        $query .= " AND rent BETWEEN 5000 AND 10000";
    } elseif ($price_range == "high") {
        $query .= " AND rent > 10000";
    }
}

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Room Rental Filter</title>
    <style>
        .filter-container {
            width: 100%;
            background:#FFFDD0;
            padding: 20px; 
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            gap: 10px;
            margin-top:-5px
           
           
        }
        .filter-container select {
            padding: 10px;
            border-radius: 6px;
            min-width: 150px;
            
        }
       
       

        
        
    </style>
</head>
<body>
    


<form method="GET"  action="#rooms" >
    <div class="filter-container">
        <select name="room_type" onchange="this.form.submit()">
            <option value="">Room Type</option>
            <option value="Single Room" <?= (isset($_GET['room_type']) && $_GET['room_type'] == 'Single Room') ? 'selected' : '' ?>>Single Room</option>
            <option value="Double Room" <?= (isset($_GET['room_type']) && $_GET['room_type'] == 'Double Room') ? 'selected' : '' ?>>Double Room</option>
            <option value="Shared Room" <?= (isset($_GET['room_type']) && $_GET['room_type'] == 'Shared Room') ? 'selected' : '' ?>>Shared Room</option>
        </select>

        <select name="status" onchange="this.form.submit()">
            <option value="">Room Status</option>
            <option value="Available" <?= (isset($_GET['status']) && $_GET['status'] == 'Available') ? 'selected' : '' ?>>Available</option>
            <option value="Unavailable" <?= (isset($_GET['status']) && $_GET['status'] == 'Unavailable') ? 'selected' : '' ?>>Unavailable</option>
        </select>

        <select name="address" onchange="this.form.submit()">
            <option value="">Location</option>
            <option value="Kathmandu" <?= (isset($_GET['address']) && $_GET['address'] == 'Kathmandu') ? 'selected' : '' ?>>Kathmandu</option>
            <option value="Lalitpur" <?= (isset($_GET['address']) && $_GET['address'] == 'Lalitpur') ? 'selected' : '' ?>>Lalitpur</option>
            <option value="Bhaktapur" <?= (isset($_GET['address']) && $_GET['address'] == 'Bhaktapur') ? 'selected' : '' ?>>Bhaktapur</option>
        </select>

        <select name="price" onchange="this.form.submit()">
            <option value="">Price Range</option>
            <option value="low" <?= (isset($_GET['price']) && $_GET['price'] == 'low') ? 'selected' : '' ?>>Under Rs. 5,000</option>
            <option value="medium" <?= (isset($_GET['price']) && $_GET['price'] == 'medium') ? 'selected' : '' ?>>Rs. 5,000 – 10,000</option>
            <option value="high" <?= (isset($_GET['price']) && $_GET['price'] == 'high') ? 'selected' : '' ?>>Above Rs. 10,000</option>
        </select>
    </div>


</form>


   

</body>
</html>
