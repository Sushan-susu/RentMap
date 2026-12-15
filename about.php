<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us | EasyRoom</title>
  <link rel="stylesheet" href="style.css"> <!-- Your main CSS file -->
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background: #f0f2f5;
    }

    .about-container {
      max-width: 1100px;
      margin: 50px auto;
      background: white;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      animation: fadeIn 0.5s ease-in-out;
    }

    .about-container h1 {
      text-align: center;
      font-size: 36px;
      color: #1e3c72;
      margin-bottom: 10px;
    }

    .about-container p {
      font-size: 17px;
      color: #333;
      line-height: 1.8;
      margin: 15px 0;
    }

    .about-container h3 {
      font-size: 22px;
      color: #0a2540;
      margin-top: 30px;
      border-left: 5px solid #3498db;
      padding-left: 10px;
    }

    /* Fancy bullet points */
    .about-container p::before {
      content: '•';
      color: #3498db;
      display: inline-block;
      width: 1em;
      margin-left: -1em;
    }

    /* Remove bullets for first two paragraphs and last one */
    .about-container p:first-of-type::before,
    .about-container p:last-of-type::before {
      content: '';
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <?php include("navbar.php"); ?>

  <div class="about-container">
    <h1>About </h1>

    <p><strong>RentMap</strong> is an online platform designed to simplify the process of finding and renting rooms for students, travelers, and working individuals who are moving to a new city. Our mission is to bridge the gap between property owners and people looking for affordable and suitable accommodation.</p>

    <h3>Who We Help</h3>
    <p>Whether you are a college student searching for a room near your university, a working professional relocating for a job, or someone simply exploring a new city — EasyRoom makes it easy to find the perfect place to stay.</p>

    <h3>What We Offer</h3>
    <p>✔️ Room Listings with detailed information</p>
    <p>✔️ Owner-submitted room details (with photos, pricing, and facilities)</p>
    <p>✔️ Filter & search to find exactly what you need</p>
    <p>✔️ Contact options to connect with the room owner directly</p>

    <h3>Why Choose Us?</h3>
    <p>✅ User-friendly interface</p>
    <p>✅ Quick and verified listings</p>
    <p>✅ Saves your time and effort in searching physically</p>
    <p>✅ Completely free for both owners and seekers</p>

    <h3>Our Goal</h3>
    <p>Our goal is to make the process of renting a room smooth, fast, and trustworthy for both room owners and those who need accommodation — all from the comfort of your device.</p>

    <p>Thank you for using <strong>RentMap</strong>. We’re here to help you find your perfect space to stay.</p>
  </div>

</body>
</html>
