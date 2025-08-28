<?php
session_start();
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. DB CONNECTION
    $conn = new mysqli("localhost", "root", "", "buyit");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // 2. SANITIZE INPUT
    $identifier = $conn->real_escape_string($_POST["identifier"]);
    // Password is sent as plain text from the form, but stored hashed in DB
    // Get the plain password from the form
    $password = $_POST["password"];

    // 3. CHECK IF USER EXISTS (by username OR email OR tel)
    $sql = "SELECT * FROM seller WHERE 
            seller_username = '$identifier'";

    $result = $conn->query($sql);

    // 4. VERIFY PASSWORD
    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['seller_password'])) {
            $_SESSION["seller"] = $user;
            header("Location: indexed.html"); // Redirect to homepage
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "User not found.";
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - HiPa</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f5f5f5;
      margin: 0;
      padding: 40px 0;
    }

    .logo-section {
      text-align: center;
      margin-bottom: 10px;
    }

    .logo-section img {
      width: 36px;
      vertical-align: middle;
    }

    .logo-section h1 {
      display: inline-block;
      font-size: 28px;
      margin: 0 10px;
      vertical-align: middle;
      font-weight: 700;
      color: #243e51;
    }

    .logo-section p {
      margin: 5px 0 20px;
      color: #6c757d;
      font-size: 14px;
    }

    .login-title {
      text-align: center;
      font-size: 16px;
      font-weight: bold;
      color: #243e51;
      margin-bottom: 10px;
    }

    form {
      background-color: #fff;
      max-width: 400px;
      margin: auto;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    input[type="text"],
    input[type="password"] {
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
      transition: border-color 0.3s;
    }

    input:focus {
      outline: none;
      border-color: #007bff;
    }

    button {
      background-color: #007bff;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    button:hover {
      background-color: #0056b3;
    }

    .error {
      color: red;
      text-align: center;
      font-size: 14px;
    }

    .register-link {
      text-align: center;
      font-size: 14px;
      margin-top: 10px;
    }

    .register-link a {
      color: #007bff;
      text-decoration: none;
    }

    .register-link a:hover {
      text-decoration: underline;
    }

    @media (max-width: 480px) {
      form {
        margin: 20px;
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <div class="logo-section">
    <img src="https://cdn-icons-png.flaticon.com/512/263/263142.png" alt="cart" />
    <h1>HiPa</h1>
    <p>affordable & adorable</p>
  </div>

  <p class="login-title">Seller Login</p> <!-- 👈 ADDED TITLE -->

  <form method="POST" action="">
    <?php if ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <input type="text" name="identifier" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <!-- //password reset link -->
    <a href="reset_password.php" style="text-align: center; display: block ; margin-bottom: 10px; color: #007bff;">Forgot Password?</a>
    <button type="submit">Login</button>

    <div class="register-link">
      Not registered? <a href="seller_signup.php">Create an account</a>
    </div>
  </form>

</body>
</html>
