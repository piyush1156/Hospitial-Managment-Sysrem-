<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - NEXUS Hospital</title>
  <style>
    /* Global Styles */
    body, html {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background: #f4f7f9;
      color: #333;
      line-height: 1.6;
    }

    header {
      background: #0077cc;
      color: white;
      padding: 20px;
      text-align: center;
    }

    header h1 {
      font-size: 2.5em;
      margin: 0;
    }

    /* Navigation Bar */
    nav {
      background: #005b96;
      text-align: center;
      padding: 10px 0;
    }

    nav a {
      color: white;
      text-decoration: none;
      padding: 10px 20px;
      margin: 0 15px;
      font-size: 1.1em;
    }

    nav a:hover {
      background-color: #004080;
    }

    /* Contact Section */
    section {
      padding: 50px 20px;
      text-align: center;
      background: #ffffff;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      margin: 20px 0;
      border-radius: 8px;
    }

    section h2 {
      color: #0077cc;
      font-size: 2.5em;
      margin-bottom: 20px;
    }

    section p {
      font-size: 1.2em;
      margin: 20px auto;
      max-width: 800px;
      line-height: 1.6;
    }

    /* Contact Details */
    .contact-details {
      display: flex;
      justify-content: space-between;
      margin-top: 40px;
    }

    .contact-info {
      width: 45%;
    }

    .contact-info p {
      font-size: 1.1em;
      margin: 15px 0;
    }

    .contact-info h3 {
      color: #005b96;
      font-size: 1.8em;
      margin-bottom: 15px;
    }

    .contact-form {
      width: 45%;
      background: #eef7ff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .contact-form input, .contact-form textarea {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 4px;
      border: 1px solid #ccc;
      font-size: 1em;
    }

    .contact-form button {
      background-color: #0077cc;
      color: white;
      padding: 12px 20px;
      border-radius: 5px;
      border: none;
      font-size: 1.1em;
      cursor: pointer;
    }

    .contact-form button:hover {
      background-color: #005b96;
    }

    /* Footer Section */
    footer {
      text-align: center;
      padding: 20px;
      background: #0077cc;
      color: white;
    }

    footer p {
      margin: 0;
    }

    /* Google Map Embed */
    .map-container {
      margin-top: 50px;
      text-align: center;
    }

    .map-container iframe {
      width: 100%;
      height: 450px;
      border: 0;
      border-radius: 8px;
    }

  </style>
</head>
<body>

  <!-- Header Section -->
  <header>
    <h1>🏥 NEXUS Hospital</h1>
    <p>Compassion. Innovation. Trust.</p>
  </header>

  <!-- Navigation Bar -->
  <nav>
    <a href="index.html">Home</a>
    <a href="about.html">About Us</a>
    <a href="services.html">Services</a>
    <a href="contact.html">Contact</a>
  </nav>

  <!-- Contact Section -->
  <section>
    <h2>Contact Us</h2>
    <p>We are here to help! Please reach out to us through any of the following channels or fill out the form below to send us a message. Your health and well-being are our top priority.</p>

    <!-- Contact Details -->
    <div class="contact-details">
      <!-- Contact Info -->
      <div class="contact-info">
        <h3>Our Address</h3>
        <p><strong>NEXUS Hospital</strong></p>
        <p>123 Dehradun City </p>
        <p><strong>Phone:</strong> <a href="tel:+1234567890">+1 234 567 890</a></p>
        <p><strong>Email:</strong> <a href="mailto:info@nexushospital.com">info@nexushospital.com</a></p>
      </div>

      <!-- Contact Form -->
      <div class="contact-form">
        <h3>Send Us a Message</h3>
        <form action="send_message.php" method="POST">
          <input type="text" name="name" placeholder="Your Name" required>
          <input type="email" name="email" placeholder="Your Email" required>
          <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
          <button type="submit">Send Message</button>
        </form>
      </div>
    </div>

    <!-- Google Map Embed -->
    <div class="map-container">
      <h3>Find Us Here</h3>
      <iframe src="https://maps.app.goo.gl/K97Wnsjs2bR5n93Z6" allowfullscreen></iframe>
    </div>
  </section>

  <!-- Footer Section -->
  <footer>
    <p>&copy; 2025 NEXUS Hospital. All Rights Reserved.</p>
  </footer>

</body>
</html>
