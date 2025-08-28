<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Seller Signup</title>
  <style>
    * {
      font-family: Arial, sans-serif;
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background: #f0f4f8;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }

    form {
      width: 100%;
      max-width: 400px;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .logo {
      text-align: center;
      font-size: 26px;
      font-weight: bold;
      color: #2c3e50;
      margin-bottom: 5px;
    }

    .logo p {
      font-size: 13px;
      color: #7f8c8d;
      margin-top: 5px;
    }

    .describe {
      text-align: center;
      font-size: 20px;
      margin: 20px 0;
      color: #34495e;
    }

    label {
      display: block;
      margin: 10px 0 5px;
      font-weight: bold;
      color: #333;
    }

    input[type="text"],
    input[type="password"],
    select {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    input:focus,
    select:focus {
      border-color: #4CAF50;
      outline: none;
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
      margin-top: 10px;
    }

    button:hover {
      background: #219150;
    }

    @media (max-width: 480px) {
      form {
        padding: 20px 15px;
      }

      .logo {
        font-size: 22px;
      }

      .describe {
        font-size: 18px;
      }

      input, select, button {
        font-size: 15px;
      }
    }
  </style>
</head>
<body>
  <form action="seller_form.php" method="post">
    <div class="logo">
      🛒 HiPa
      <p>affordable & adorable</p>
    </div>

    <div class="describe">Seller Signup Form</div>

    <label for="seller_name">Seller Name</label>
    <input type="text" name="seller_name" placeholder="Seller Name" required>

    <label for="seller_district">Seller District</label>
    <select name="seller_district" required>
      <option value="">-- Select District --</option>
      <option value="gatsibo">Gatsibo</option>
      <option value="kayonza">Kayonza</option>
      <option value="kirehe">Kirehe</option>
      <option value="ngoma">Ngoma</option>
      <option value="nyagatare">Nyagatare</option>
      <option value="rwamagana">Rwamagana</option>
      <option value="bugesera">Bugesera</option>
      <option value="muhanga">Muhanga</option>
      <option value="kamonyi">Kamonyi</option>
      <option value="musanze">Musanze</option>
      <option value="nyabihu">Nyabihu</option>
      <option value="rubavu">Rubavu</option>
      <option value="rutsiro">Rutsiro</option>
      <option value="nyamasheke">Nyamasheke</option>
      <option value="rusizi">Rusizi</option>
      <option value="burera">Burera</option>
      <option value="gicumbi">Gicumbi</option>
      <option value="rulindo">Rulindo</option>
      <option value="nyamagabe">Nyamagabe</option>
      <option value="ruhango">Ruhango</option>
      <option value="nyanza">Nyanza</option>
      <option value="huye">Huye</option>
      <option value="gakenke">Gakenke</option>
      <option value="nyaruguru">Nyaruguru</option>
      <option value="gisagara">Gisagara</option>
    </select>

    <label for="seller_tel">Telephone No.</label>
    <input type="text" name="seller_tel" placeholder="+250..." required>

    <label for="seller_email">Email Address</label>
    <input type="text" name="seller_email" placeholder="seller_email@example.com" required>

    <label for="seller_username">Username</label>
    <input type="text" name="seller_username" placeholder="seller_username" required>

    <label for="seller_password">Password</label>
    <input type="password" name="seller_password" placeholder="••#E%^FRty1" required>
    <div class="g-recaptcha" data-sitekey="6LceG4srAAAAAM8sK7zEZ2RF032RD9iFX9Liz9_d"></div>
        <br>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <button type="submit">Submit</button>
    <p style="text-align: center; margin-top: 15px;">Already have an account? <a href="login.php">Login</a></p>
    <p style="text-align: center; font-size: 10px; margin-top: 5px;">By signing up, you agree to our <a href="terms.php">Terms of Service</a>.</p>
    <!-- //signup by google -->
    <a href="google_signup.php" style="display: block; text-align: center; background: #257db8cc; color: white; padding: 10px; border-radius: 5px; text-decoration: none; font-weight: bold;">
      <svg xmlns="http://www.w3.org/2000/svg" style="vertical-align: middle; margin-right: 8px;" width="20" height="20" viewBox="0 0 48 48">
      <g>
        <path fill="#4285F4" d="M44.5 20H24v8.5h11.7C34.7 33.1 30.1 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.9 1.1 8.1 2.9l6.4-6.4C34.5 5.1 29.6 3 24 3 12.9 3 4 11.9 4 23s8.9 20 20 20c11 0 19.7-8 19.7-20 0-1.3-.1-2.7-.3-4z"/>
        <path fill="#34A853" d="M6.3 14.7l7 5.1C15.7 16.2 19.5 13 24 13c3.1 0 5.9 1.1 8.1 2.9l6.4-6.4C34.5 5.1 29.6 3 24 3c-7.2 0-13.4 4.1-16.7 10.1z"/>
        <path fill="#FBBC05" d="M24 43c5.6 0 10.3-1.8 13.7-4.9l-6.3-5.2C29.7 34.9 27 36 24 36c-6.1 0-10.7-2.9-13.7-7.2l-7 5.4C6.6 39 14.1 43 24 43z"/>
        <path fill="#EA4335" d="M44.5 20H24v8.5h11.7c-1.2 3.2-4.1 5.5-7.7 5.5-3.1 0-5.9-1.1-8.1-2.9l-6.4 6.4C13.5 42.9 18.4 45 24 45c11 0 19.7-8 19.7-20 0-1.3-.1-2.7-.3-4z"/>
      </g>
      </svg>
      Sign Up with Google
    </a>
    

  </form>
</body>
</html>
