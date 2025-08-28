<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'hirwapatrick90@gmail.com'; // 🔁 your Gmail
        $mail->Password   = 'gfqq eydh ahkm ylub';   // 🔁 App Password (NOT your normal Gmail password)
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Email settings
        $mail->setFrom('hirwapatrick90@gmail.com', 'HiPa Contact');
        $mail->addAddress('hirwapatrick90@gmail.com'); // Where to send

        $mail->Subject = 'New Contact from Hipa Website';
        $mail->Body    = "Name: $name\nEmail: $email\n\nMessage:\n$message";

        $mail->send();
        $success = "Your message has been sent successfully!";
    } catch (Exception $e) {
        $error = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us - Hipa</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 400px;
      margin: 40px auto;
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
    }

    .header {
      text-align: center;
      margin-bottom: 20px;
    }

    .header h2 {
      font-size: 24px;
      color: #2c3e50;
      margin-bottom: 5px;
    }

    .tagline {
      font-size: 14px;
      color: #27ae60;
      font-weight: bold;
    }

    .call {
      text-align: center;
      font-size: 15px;
      margin-top: 10px;
    }

    .call a {
      color: #2980b9;
      text-decoration: none;
    }

    input[type="text"],
    input[type="email"],
    textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    textarea {
      height: 100px;
      resize: vertical;
    }

    button {
      width: 100%;
      padding: 12px;
      background: #27ae60;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
    }

    button:hover {
      background: #219150;
    }

    .whatsapp, .moreinfo {
      text-align: center;
      margin-top: 10px;
    }

    .whatsapp a {
      color: #25D366;
      text-decoration: none;
      font-weight: bold;
    }

    .moreinfo a {
      color: #2980b9;
      font-size: 14px;
    }

    .dev {
      font-size: 11px;
      text-align: center;
      margin-top: 12px;
      color: #aaa;
    }

    .success {
      color: green;
      text-align: center;
      font-size: 14px;
      background: 007bff;
    }

    .error {
      color: red;
      text-align: center;
      font-size: 14px;
    }

    footer {
      background: #222;
      color: #ccc;
      text-align: center;
      font-size: 13px;
      padding: 15px 10px;
      margin-top: 30px;
    }

    footer a {
      color: #ff9900;
      text-decoration: none;
    }

    footer a:hover {
      text-decoration: underline;
    }

    @media (max-width: 480px) {
      .container {
        margin: 20px;
        padding: 20px;
      }

      .header h2 {
        font-size: 20px;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="header">
      <h2>📞 Contact Us</h2>
      <p class="tagline">Deals you can't resist. Talk to us now!</p>
    </div>

    <div class="call">
      📱 Call us now: <a href="tel:+250783918930">0783918930</a>
    </div>

    <?php if (!empty($success)) echo "<p class='success' style='background: 000bff'>$success</p>"; ?>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="post" action="">

      <!-- 🔥 Motivational Text Before Name -->
      <p style="font-size: 13px; color: #444; margin-bottom: 15px;">
        🛍️ Find products you’ll love, from sellers near you.<br>
        🤝 We make connecting with sellers simple, fast, and direct.
      </p><br><br>

      <input type="text" name="name" placeholder="Your Name" required />

      <input type="email" name="email" placeholder="Your Email" required />

      <textarea name="message" placeholder="Your Message" required></textarea>
      <button type="submit">Send Message</button>
    </form>

    <div class="whatsapp">
      <a href="https://wa.me/250794990264" target="_blank">💬 Chat with us on WhatsApp</a>
    </div>

    <div class="moreinfo">
      <a href="aboutus.php">📄 For more info, visit our About Us page</a>
    </div>

    <div class="dev">
      Dev: deogratias | Ngarama 🌍
    </div>
  </div>

  <footer>
    &copy; 2025 hipa.com — All rights reserved.<br>
    Need help? <a href="mailto:support@hipa.com">Email Us</a> or <a href="aboutus.php">Learn More</a>
  </footer>

</body>
</html>
