<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Client Signup - HIPPA</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f5f5f5;
      margin: 0;
      padding: 40px 0;
    }

    .logo-section {
      text-align: center;
      margin-bottom: 20px;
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
    input[type="password"],
    input[type="email"],
    input[type="tel"] {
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

  <form action="client_form.php" method="post">
    <input type="text" name="client_name" placeholder="Client Name" required>
    <input type="text" name="client_district" placeholder="District" required>
    <input type="text" name="client_sector" placeholder="Sector" required>
    <input type="tel" name="client_tel" placeholder="Telephone" required>
    <input type="email" name="client_email" placeholder="Email" required>
    <input type="text" name="client_username" placeholder="Username" required>
    <input type="password" name="client_password" placeholder="Password" required>
    <button type="submit">Submit</button>
  </form>

</body>
</html>
