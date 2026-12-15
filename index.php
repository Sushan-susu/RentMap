<?php
include 'db.php';

// Fetch all room listings





if (isset($_GET['filter']) && $_GET['filter'] === 'available') {
    // Only fetch rooms where room_table is 'Available'
    $query = "SELECT * FROM room_detail WHERE status = 'Available'";
} else {
    // Show all rooms
    $query = "SELECT * FROM room_detail";
}

$result = $conn->query($query);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Rooms</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

       

        .room-grid {
             display: grid;
             grid-template-columns: repeat(4, 1fr);
             gap: 30px;
            
        }

        .room-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow: hidden;
            width: 100%;
            padding:10px;
            height:280px;
            gap:50px;
            margin-top:20px;

            
            
        }
         @media (max-width: 1115px) {
             .room-grid {
             display: grid;
             grid-template-columns: repeat(4, 1fr);
             gap: 30px;
            
        }
   
  }
   @media (max-width: 946px) {
             .room-grid {
             display: grid;
             grid-template-columns: repeat(3, 1fr);
             gap: 30px;
            
        }
   
  }
   @media (max-width: 725px) {
     
        .room-card{
            height:320px;

        }
     

    }
     @media (max-width: 706px) {
     
        .room-grid {
             display: grid;
             grid-template-columns: repeat(2, 1fr);
             gap: 30px;
            
        }

    }
     @media (max-width: 461px) {
     
        .room-card{
            width:100%;
            height:32px;}
            .room-grid {
             display: grid;
             grid-template-columns: repeat(1, 1fr);
             gap: 30px;
            
        }
            

        }
    }
     @media (max-width: 397px) {
     
        .room-card{
            width:100%;
            height:330px;
            

        }
    }
      @media (max-width: 324px) {
     
         .room-grid {
             display: grid;
             grid-template-columns: repeat(1, 1fr);
             gap: 30px;
            
        }

    }
     

        .room-card:hover {
            transform: translateY(-5px);
        }

        .room-card img {
            width: 100%;
            height: 120px;
            object-fit: cover;
        }

        .room-info {
            padding: 5px;
            gap:800px;
            
        }

        .room-info h3 {
            margin: 0 0 10px;
            color: #007bff;
        }

        .room-info p {
            margin: 5px 0;
            color: #555;
        }
        #btn {
    display: inline-block;
    text-align: center;
    background-color:green;
    color: white;
    width: 100px;
    border-radius: 5px;
    padding: 3px;
    margin-top: 5px;
    text-decoration: none;
    font-size:15px;
        }
        .hero {
    width: 100%;
    height: 77vh;
    background: linear-gradient(to right, #3498db, #8e44ad);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 0 20px;
    position: relative;
    
  }

  .hero-content {
    max-width: 700px;
  }

  .hero h1 {
    font-size: 48px;
    font-weight: bold;
    margin-bottom: 20px;
    animation: fadeInUp 1s ease-in-out;
  }

  .hero p {
    font-size: 20px;
    margin-bottom: 30px;
    line-height: 1.5;
    animation: fadeInUp 1.5s ease-in-out;
  }
  .hero-btn {
    display: inline-block;
    background-color: white;
    color: #3498db;
    padding: 12px 25px;
    border-radius: 30px;
    font-weight: bold;
    text-decoration: none;
    transition: 0.3s ease;
    animation: fadeInUp 2s ease-in-out;
  }

  .hero-btn:hover {
    background-color: #f0f0f0;
    transform: scale(1.05);
  }

  @keyframes fadeInUp {
    0% {
      opacity: 0;
      transform: translateY(40px);
    }
    100% {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @media (max-width: 768px) {
    .hero h1 {
      font-size: 32px;
    }

    .hero p {
      font-size: 16px;
    }
  }
  nav {
  position: sticky;
  top: 0;
  z-index: 1000; /* ensures it stays above other content */
 box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}
.hero{
   z-index: 800;
  
}
 @media (max-width: 768px) {
           #list{
            display:none;
           }
   
  }
  .line{
      width:100%;
      height:5px;
      background-color:#C0C0C0;
      margin-top:20px;

  }
  
.contact-section {
  background: #f9f9f9;
  padding: 60px 20px;
  font-family: 'Segoe UI', sans-serif;
}



.contact-container {
  max-width: 1100px;
  margin: auto;
  text-align: center;
}

.contact-section h2 {
  font-size: 2.5em;
  margin-bottom: 10px;
  color: #333;
}

.contact-section p {
  color: #666;
  margin-bottom: 30px;
}

.contact-box {
  display: flex;
  flex-wrap: wrap;
  gap: 30px;
  justify-content: center;
  align-items: flex-start;
}

.contact-info {
  flex: 1;
  min-width: 250px;
  text-align: left;
}

.contact-info h3 {
  margin-bottom: 15px;
  color: #444;
}

.contact-info p {
  margin: 8px 0;
  color: #555;
}

.contact-form {
  flex: 1;
  min-width: 300px;
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.contact-form input,
.contact-form textarea {
  padding: 12px 15px;
  border: 1px solid #ccc;
  border-radius: 8px;
  resize: none;
  font-size: 16px;
  width: 100%;
}

.contact-form button {
  background: #007BFF;
  color: #fff;
  padding: 12px;
  font-size: 16px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: background 0.3s ease;
}

.contact-form button:hover {
  background: #0056b3;
}

@media (max-width: 768px) {
  .contact-box {
    flex-direction: column;
    align-items: center;
  }
}

   </style>
</head>
<body>
    <?php include 'Navbar.php';?>
    <header class="hero">
  <div class="hero-content">
    <h1>Find Your Perfect Room</h1>
    <p>Discover rooms near your college, job, or new city — easy, fast, and reliable.</p>
    <a href="#explore" class="hero-btn">Explore Now</a>
  </div>
</header>
<div class="line2" style="width:100%; height:10px; border-radius:25px; background-color:#757575;"></div>
<?php include 'dropdown.php';?>
<div class="line2" style="width:100%; height:10px; border-radius:25px; background-color:#757575;"></div>
     
   
<section id="rooms">
    <div class="room-grid">
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="room-card" style="height:320px">
                <?php if (!empty($row['image1'])): ?>
                    <img src="<?= $row['image1'] ?>" alt="Room Image">
                <?php else: ?>
                    <img src="placeholder.jpg" alt="No Image">
                <?php endif; ?>

                <div class="room-info">
                    <h3><?= $row['owner_name'] ?></h3>
                    
                    <p><strong>Address:</strong> <?= $row['address'] ?></p>
                    <p><strong>Phone:</strong> <?= $row['contact_numbers'] ?></p>
                    <p><strong>Rent:</strong> Rs. <?= $row['rent'] ?> <strong>/month</strong> </p>
                    <div class="sta" style="display:flex; margin-top:17px; justify-content:space-between;">
                    
                   <a id="btn" href="room_detail1.php?id=<?= $row['id'] ?>">Room Details</a>
                
                 <?php
                     $status = $row['status'];
                if ($status == "Available") {
                    echo '<p class="status" style="color:green;">Available</p>';
                } else {
                    echo '<p  class="status" style="color:red;">Unavailable</p>';
                }
                ?>


              

                   </div>

                </div>
            </div>
           
        <?php endwhile; ?>
    </div>
</section>
    <div class="line"></div>
     <section class="contact-section" >
  <div class="contact-container">
   
    <h2>Get in Touch</h2>
    <p>If you have any questions, feedback, or inquiries, feel free to reach out to us. We’d love to hear from you!</p>

    <div class="contact-box">
     
      <div class="contact-info">
        <h3>Contact Information</h3>
        <p><strong>Email:</strong> support@roomfinder.com</p>
        <p><strong>Phone:</strong> +977-9876543210</p>
        <p><strong>Address:</strong> RoomFinder Pvt. Ltd., Kathmandu, Nepal</p>
      </div>

      <form action="send_message.php" method="post" class="contact-form">
        <input type="text" name="name" placeholder="Your Name" required />
        <input type="email" name="email" placeholder="Your Email" required />
        <input type="text" name="subject" placeholder="Subject" />
        <textarea name="message" rows="5" placeholder="Your Message..." required></textarea>
        <button type="submit">Send Message</button>
      </form>
    </div>
  </div>
  
</section>

 
 <?php include 'footer.php';?>
 
</body>
</html>

<?php $conn->close(); ?>
