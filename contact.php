
<section class="contact-section">
  <div class="contact-container">
    <div id="btn2">
    <a href="index.php" >Back to homepage</a>
    </div>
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


<style>
    #btn2{
        height:40px;
        width:150px;
        background-color:blue;
        display:flex;
        align-items:center;
        justify-content:center;
        border-radius:10px;
        text-decoration:none;
        color:white;
        margin-bottom:30px;
    }
     #btn2 a{
         text-decoration:none;
        color:white;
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
