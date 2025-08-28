<?php
session_start();
$conn = new mysqli("localhost", "root", "", "buyit");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Check if the user is already logged in
if (isset($_SESSION['seller'])) {
    header("Location: indexed.html"); // Redirect to homepage if already logged in
    exit();
}

// Include PHPMailer classes
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function send_reset_code($email, $code) {
    $mail = new PHPMailer(true);
    try {
        // SMTP configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Use your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'hirwapatrick90@gmail.com'; // Your SMTP username
        $mail->Password = 'gfqq eydh ahkm ylub';    // Your SMTP password or app password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('no-reply@buyit.com', 'BuyIt');
        $mail->addAddress($email);

        $mail->Subject = "Your Password Reset Code";
        $mail->Body = "Your password reset code is: $code";

        $mail->send();
    } catch (Exception $e) {
        echo "<p style='color:red;'>Mailer Error: {$mail->ErrorInfo}</p>";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['email'])) {
        // Step 1: Generate and send code
        $email = $_POST['email'];
        $code = random_int(100000, 999999);
        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_code'] = $code;
        send_reset_code($email, $code);
        echo "A reset code has been sent to your email.";
        // Show form to enter code and new password
        echo '<form method="post">
                <input type="text" name="code" placeholder="Enter 6-digit code" required>
                <input type="password" name="new_password" placeholder="New Password" required>
                <button type="submit" name="verify">Verify & Reset</button>
              </form>';
        exit;
    }
    if (isset($_POST['verify'])) {
        // Step 2: Verify code and reset password
        $input_code = $_POST['code'];
        $new_password = $_POST['new_password'];
        if (isset($_SESSION['reset_code'], $_SESSION['reset_email']) && $input_code == $_SESSION['reset_code']) {
            $email = $_SESSION['reset_email'];
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE seller SET seller_password=? WHERE seller_email=?");
            if ($stmt) {
            $stmt->bind_param("ss", $hashed, $email);
            if ($stmt->execute()) {
                unset($_SESSION['reset_code'], $_SESSION['reset_email']);
                echo "<script>alert('Password reset successful'); window.location.href='login.php';</script>";
            } else {
                echo "<p style='color:red;'>Failed to reset password. Please try again.</p>";
            }
            $stmt->close();
            } else {
            echo "<p style='color:red;'>Database error. Please try again later.</p>";
            }
        } else {
            echo "<script>alert('Invalid code. Please try again.');</script>";
            // Show initial form to start resetting password
            echo '<form method="post">
                    <input type="email" name="email" placeholder="Your Email" required>
                    <button type="submit">Send Reset Code</button>
                  </form>';
        };
        exit;
    };
} else {
    // If not POST, show the initial form to enter email
    echo '<form method="post">
            <input type="email" name="email" placeholder="Your Email" required>
            <button type="submit">Send Reset Code</button>
          </form>';
}
// Show initial form
echo '<form method="post">
        <input type="email" name="email" placeholder="Your Email" required>
        <button type="submit">Send Reset Code</button>
      </form>';

?>