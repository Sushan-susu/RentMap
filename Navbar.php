<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Modern Navbar</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background-color: #f5f5f5;
    }

    nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #333;
      padding: 10px 30px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .logo {
      font-size: 24px;
      font-weight: bold;
      color: #2c3e50;
      color:white;
    }

    .nav-center {
      display: flex;
      align-items: center;
      flex: 1;
      margin: 0 30px;
    }

    .nav-center input[type="text"] {
      width: 100%;
      padding: 10px 15px;
      border: 1px solid #ccc;
      border-radius: 30px;
      outline: none;
      transition: 0.3s ease;
      font-size: 16px;
    }

    .nav-center input[type="text"]:focus {
      border-color: #3498db;
      box-shadow: 0 0 5px rgba(52, 152, 219, 0.3);
    }

    .nav-links {
      display: flex;
      gap: 20px;
      align-items: center;
      color:white;
     
      justify-content: center;
      
    }

    .nav-links a {
      text-decoration: none;
      color:white;
      font-size: 16px;
      padding: 8px 12px;
     
    }

   

    .profile-icon {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      overflow: hidden;
      border: 2px solid #3498db;
    }

    .profile-icon img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    @media (max-width: 768px) {
      nav {
        flex-direction:column;
        align-items: flex-start;
       
      }
        @media (max-width: 397px) {
    .nav-links {
      display: flex;
      gap: 100px;
      align-items: center;
      color:white;
     
      justify-content: center;
      
    }
    .profile-icon{
      margin-left:30px;
    }
       
      }

      .nav-links {
      display: flex;
      gap: 20px;
      align-items: center;
      color:white;
     
      justify-content: center;
      
    }


      .nav-center {
        width: 100%;
        margin: 10px 0;
      }

      .nav-links {
        
        gap: 5px;
        width: 100%;
        display:flex;
        align-items:center;
        justify-content:center;
       
      }
      


      .nav-links a {
        width: 20%;
      }
    }
    
 
 
  
 

  
</style>

  </style>
</head>
<body>

  <nav>
    <div class="logo">RentMap</div>

    <div class="nav-center">
      <input type="text" placeholder="Search for rooms, locations...">
    </div>

    <div class="nav-links">
      <a href="index.php">Home</a>
      <a href="about.php">About</a>
      <a href="contact.php">Contact</a>
      <a href="form.php" id="list">List Room</a>
      <div class="profile-icon">
        <img src="https://i.pravatar.cc/40" alt="User Profile">
      </div>
    </div>
  </nav>
 
</body>
</html>
