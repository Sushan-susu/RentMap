<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Room Details Form</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f5f5f5;
      margin: 0;
      padding: 0;
    }

    .form-container {
      max-width: 800px;
      margin: 40px auto;
      background: #fff;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
     
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }

    label {
      font-weight: bold;
      margin-top: 15px;
      display: block;
    }

    input[type="text"], input[type="number"], textarea, select {
      width: 100%;
      padding: 10px;
      margin-top: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .checkbox-group, .radio-group, .flex-upload {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 5px;
    }

    .checkbox-group label, .radio-group label {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: normal;
      
    }

    .flex-upload input[type="file"] {
      flex: 1;
    }

    .optional-section {
      margin-top: 10px;
    }

    .toggle-button {
      background: #007bff;
      color: white;
      border: none;
      padding: 5px 10px;
      border-radius: 4px;
      cursor: pointer;
      font-size: 14px;
    }

    .hidden {
      display: none;
    }

    button[type="submit"] {
      margin-top: 20px;
      background-color:green;
      color: white;
      padding: 10px 18px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      display: block;
      width: 30%;
    }

    button[type="submit"]:hover {
      background-color: #218838;
    }
    #btn{
      background-color:green;
      color:white;
      text-decoration: none;
      border-radius: 5px;
      padding:5px;
      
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

  <div class="form-container" >
    <a id="btn" href="index.php">Go to home page</a>

    <h2>Room Details Form</h2>
    <form action="submit_room.php" method="post" enctype="multipart/form-data"  >

      <label>Owner Name:</label>
      <input type="text" name="owner_name" required>

      <label>Contact Numbers:</label>
      <input type="text" name="contact_number[]" placeholder="Contact Number">
      <input type="text" name="contact_number[]" placeholder="Optional Contact">
      <input type="text" name="whatsapp_numbers[]" placeholder="WhatsApp Number">

      <label>Address:</label>
      <textarea name="address" rows="2" required></textarea>

       <label>Category:</label>
        <div class="radio-group">
        <label><input type="radio" name="category" value="Room" required> Room</label>
        <label><input type="radio" name="category" value="Flat"> Flat</label>
       
      </div>
      

      <label id="room" style="margin-top:30px;">Type of Room:</label>
      <div class="radio-group">
        <label><input type="radio" name="room_type" value="only Single Room "> Single Room only</label>
        <label><input type="radio" name="room_type" value="only Double Room"> Double Room only</label>
        <label><input type="radio" name="room_type" value="single room with attach Kitchen/Bathroom"> single room with attach Kitchen/Bathroom</label>
        <label><input type="radio" name="room_type" value="Double room with attach Kitchen/Bathroom"> Double room with attach Kitchen/Bathroom</label>
        <label><input type="radio" name="room_type" value="single room with seperate Kitchen/Bathroom"> single room with seperate Kitchen/Bathroom</label>
        <label><input type="radio" name="room_type" value="Double room with seperate Kitchen/Bathroom"> double room with seperate Kitchen/Bathroom</label>
         <label><input type="radio" name="room_type" value="see in description box"> In Description Box</label>
        
        

        </div>

      
      

      <label>Facilities:</label>
      <div class="checkbox-group">
        <label><input type="checkbox" name="facilities[]" value="Electricity"> Electricity</label>
        <label><input type="checkbox" name="facilities[]" value="Water"> Water</label>
        <label><input type="checkbox" name="facilities[]" value="Toilet/Washroom"> Toilet/Washroom</label>
        <label><input type="checkbox" name="facilities[]" value="WiFi"> WiFi</label>
        <label><input type="checkbox" name="facilities[]" value="Fan"> Fan</label>
        <label><input type="checkbox" name="facilities[]" value="Single Bed per Room"> Single Bed per Room</label>
        <label><input type="checkbox" name="facilities[]" value="Double Bed per Room"> Double Bed per Room</label>
        <label><input type="checkbox" name="facilities[]" value="Multiple Bed"> Multiple Bed</label>
        <label><input type="checkbox" name="facilities[]" value="AC"> AC</label>
      </div>
      <div class="optional-section">
        <button type="button" class="toggle-button" onclick="toggleSection('extraFacilities')">Add Other Facilities</button>
        <textarea id="extraFacilities" class="hidden" name="extra_facilities" rows="2" placeholder="Other Facilities"></textarea>
      </div>

      <label>Rent:</label>
      <input type="number" name="rent" required>

      <label>WiFi Charge:</label>
      <input type="number" name="wifi_charge">

      <label>Electricity Charge:</label>
      <input type="number" name="electricity_charge">

      <div class="optional-section">
        <button type="button" class="toggle-button" onclick="toggleSection('otherCharges')">Add Other Charges</button>
        <textarea id="otherCharges" class="hidden" name="other_charges" rows="2" placeholder="Other Charges Description"></textarea>
      </div>

      <label>Available For:</label>
      <div class="radio-group">
        <label><input type="checkbox" name="available_for" value="single Person" > single Person</label>
        <label><input type="checkbox" name="available_for" value="Double Person"> Double Person</label>
        <label><input type="checkbox" name="available_for" value="Not more than 3 or 4"> Not more than 3 or 4</label>
        <label><input type="checkbox" name="available_for" value="Multiple Person"> Multiple Person</label>
        <label><input type="checkbox" name="available_for" value="For Family"> For Family</label>
        <label><input type="checkbox" name="available_for" value="Only Boys"> Only Boys</label>
        <label><input type="checkbox" name="available_for" value="Only Girls"> Only Girls</label>
      </div>

      <label>Restrictions:</label>
      <div class="checkbox-group">
        <label><input type="checkbox" name="restrictions[]" value="No Alcohol"> No Alcohol</label>
        <label><input type="checkbox" name="restrictions[]" value="No Party and Noise"> No Party and Noise</label>
        <label><input type="checkbox" name="restrictions[]" value="Non-Veg Not Allowed"> Non-Veg Not Allowed</label>
      </div>
      <div class="optional-section">
        <button type="button" class="toggle-button" onclick="toggleSection('otherRestrictions')">Add Other Restrictions</button>
        <textarea id="otherRestrictions" class="hidden" name="other_restrictions" rows="2" placeholder="Other Restrictions"></textarea>
      </div>

      <label>Upload Room Images (3):</label>
      <div class="flex-upload">
        <input type="file" name="image1" accept="image/*" required>
        <input type="file" name="image2" accept="image/*" required>
        <input type="file" name="image3" accept="image/*" required>
      </div>

      <label>Other Description:</label>
      <textarea name="additional_description" rows="3" placeholder="Any additional notes or comments..." required></textarea>
      <label><input type="radio" name="status" value="Available" required> Available</label>
      <label><input type="radio" name="status" value="unavailable" required> Unavailable </label>
       
      <button type="submit">Submit Room Details</button>
    </form>
  </div>

  <script>
    function toggleSection(id) {
      const section = document.getElementById(id);
      section.classList.toggle('hidden');
    }
  </script>
</body>
</html>
