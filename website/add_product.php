<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Add Product</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
      padding: 40px;
    }

    form {
      background: #fff;
      max-width: 600px;
      margin: auto;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    form input[type="text"],
    form input[type="number"],
    form input[type="file"],
    form input[type="tel"],
    form select,
    form button {
      display: block;
      width: 100%;
      margin-bottom: 15px;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
      box-sizing: border-box;
    }

    form input[type="file"] {
      padding: 6px;
    }

    form button {
      background-color: #2f8bfd;
      color: white;
      font-weight: bold;
      border: none;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    form button:hover {
      background-color: #216dda;
    }

    form p {
      font-size: 14px;
      color: #666;
      margin: -10px 0 10px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    /* Flex for phone input group */
    .phone-group {
      display: flex;
      gap: 10px;
      margin-bottom: 15px;
    }

    .phone-group select {
      flex: 0 0 120px; /* fixed width for dropdown */
    }

    .phone-group input {
      flex: 1; /* take remaining space */
    }

    @media (max-width: 500px) {
      .phone-group {
        flex-direction: column;
      }
      .phone-group select {
        flex: 1;
      }
    }
  </style>
</head>
<body>
  <form id="productForm" action="product_form.php" method="post" enctype="multipart/form-data">
    <h2>Add Product</h2>

    <input type="text" name="product_name" placeholder="Product Name" required>

    <!-- Category -->
    <select name="product_category" required>
      <option value="">-- Select Category--</option>
      <option value="Home Tools">Home Tools</option>
      <option value="Electronics">Electronics</option>
      <option value="Clothing">Clothing</option>
      <option value="Mobiles">Mobiles</option>
      <option value="Laptops">Laptops</option>
      <option value="Furniture">Furniture</option>
      <option value="Kitchen">Kitchen</option>
      <option value="Health & Beauty">Health & Beauty</option>
      <option value="Gamepad">Gamepad</option>
      <option value="Books">Books</option>
      <option value="Baby & Kids">Baby & Kids</option>
    </select>

    <!-- Product Price -->
    <input type="number" name="product_price" placeholder="Product Price" step="0.01" required>

    <!-- Old Price -->
    <input type="number" name="product_old_price" placeholder="Old Price (Optional)" step="0.01">

    <!-- Description -->
    <input type="text" name="product_description" placeholder="Product Description" required>

    <!-- Location -->
    <input type="text" name="product_location" placeholder="Product Location" required>

    <!-- Country Code + Seller Phone in Flex -->
    <div class="phone-group">
      <select name="country_code" required>
        <option value="">--Code-</option>
        <option value="+250">🇷🇼 +250</option>
        <option value="+254">🇰🇪 +254</option>
        <option value="+255">🇹🇿 +255</option>
        <option value="+256">🇺🇬 +256</option>
        <option value="+257">🇧🇮 +257</option>
        <option value="+211">🇸🇸 +211</option>
      </select>

      <input type="tel" name="seller_tel" placeholder="Seller Phone Number" required>
    </div>

    <!-- Images -->
    <p>Upload product images (1 or more)</p>
    <p>Supported formats: JPG, PNG, GIF</p>
    <input type="file" id="product_images" name="product_images[]" accept="image/png, image/jpeg, image/gif" multiple required>

    <input type="hidden" name="MAX_FILE_SIZE" value="1000000">

    <button type="submit">Add Product</button>
  </form>

  <script>
    const locationInput = document.querySelector('input[name="product_location"]');

    // Auto-fill location
    window.onload = () => {
      if ("geolocation" in navigator) {
        navigator.geolocation.getCurrentPosition(
          async (position) => {
            const { latitude, longitude } = position.coords;

            try {
              const response = await fetch(`https://nominatim.openstreetmap.org/reverse?lat=${latitude}&lon=${longitude}&format=json&addressdetails=1`);
              const data = await response.json();
              const address = data.address;

              const country = address.country || '';
              const province = address.state || '';
              const district = address.county || '';
              const sector = address.suburb || address.city_district || '';
              const cell = address.village || address.town || address.city || '';

              const fullAddress = `${cell}, ${sector}, ${district}, ${province}, ${country}`;
              locationInput.value = fullAddress;
            } catch (error) {
              console.error("Failed to fetch location:", error);
              locationInput.placeholder = "Enter product location manually";
            }
          },
          (error) => {
            console.warn("Geolocation failed:", error.message);
            locationInput.placeholder = "Enter product location manually";
          }
        );
      } else {
        locationInput.placeholder = "Geolocation not supported";
      }
    };
  </script>
</body>
</html>
