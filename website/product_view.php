<?php
// product_view.php
$conn = new mysqli("localhost", "root", "", "buyit");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if (!isset($_GET['id'])) {
    die("No product ID specified.");
}

$product_id = intval($_GET['id']);

$sql = "SELECT product_id, product_name, product_price, product_old_price, product_description, product_image, location, seller_tel, country_code, color, category FROM products WHERE product_id = $product_id LIMIT 1";
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    die("Product not found.");
}

$product = $result->fetch_assoc();
$productImages = $productImage;
$productName = htmlspecialchars($product['product_name']);
$productPrice = number_format($product['product_price'], 2);
$productOldPrice = !empty($product['product_old_price']) ? number_format($product['product_old_price'], 2) : null;
$productDescription = nl2br(htmlspecialchars($product['product_description']));
$productImage = explode(',', $product['product_image']);
$location = htmlspecialchars($product['product_location']);
$sellerTel = htmlspecialchars($product['seller_tel']);
$countryCode = htmlspecialchars($product['country_code']);
$category = htmlspecialchars($product['product_category']);

// Compose WhatsApp phone number (digits only)
$fullPhone = preg_replace('/\D+/', '', $countryCode . $sellerTel);
$productEncoded = urlencode($productName);
$whatsAppLink = "https://wa.me/$fullPhone?text=Hello,%20I'm%20interested%20in%20$productEncoded";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title><?= $productName ?></title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .container { display: flex; gap: 20px; flex-wrap: wrap; }
    .gallery { flex: 1 1 300px; }
    .gallery img { width: 100%; max-width: 400px; cursor: pointer; margin-bottom: 10px; }
    .thumbnails { display: flex; gap: 10px; }
    .product-info { flex: 1 1 300px; }
    .price { 
        font-size: 1.5rem; 
        color: green;
     }
    .old-price { 
        text-decoration: line-through;
        color: gray; font-size: 1rem;
        margin-left: 10px; }
    .whatsapp-btn {
      background: #25D366;
      color: white;
      padding: 10px 16px;
      border-radius: 6px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      margin-top: 15px;
      font-weight: bold;
    }
    .whatsapp-btn img {
      width: 20px;
      height: 20px;
      filter: invert(1);
      margin-right: 8px;
    }
    .add-to-cart {
      background: black;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 6px;
      cursor: pointer;
      margin-top: 15px;
    }
  </style>
</head>
<body>

<h1><?= $productName ?></h1>

<div class="container">
  <div class="gallery">
    <div class="main-image">
      <img id="mainImage" src="<?= htmlspecialchars(trim($productImages[0])) ?>" alt="<?= $productName ?>">
    </div>
    <div class="thumbnails">
      <?php foreach ($productImages as $img): ?>
        <img src="<?= htmlspecialchars(trim($img)) ?>" alt="Thumbnail" class="thumb" style="width:60px; cursor:pointer;">
      <?php endforeach; ?>
    </div>
  </div>

  <div class="product-info">
    <p class="price">
      $<?= $productPrice ?>
      <?php if ($productOldPrice): ?>
        <span class="old-price">$<?= $productOldPrice ?></span>
      <?php endif; ?>
    </p>

    <p><strong>Description:</strong><br><?= $productDescription ?></p>
    <p><strong>Location:</strong> <?= $location ?></p>
    <p><strong>Category:</strong> <?= $category ?></p>
    <p><strong>Color:</strong> <?= $color ?></p>
    <p><strong>Seller Tel:</strong> <?= $countryCode ?> <?= $sellerTel ?></p>

    <label for="quantity">Quantity:</label>
    <input type="number" id="quantity" min="1" value="1" style="width: 60px;">

    <p>Total Price: $<span id="totalPrice"><?= $productPrice ?></span></p>

    <a href="<?= $whatsAppLink ?>" target="_blank" class="whatsapp-btn">
      <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/whatsapp.svg" alt="WhatsApp" />
      Contact Seller on WhatsApp
    </a>

    <button class="add-to-cart" onclick="addToCart()">Add to Cart</button>
  </div>
</div>

<script>
  document.querySelectorAll('.thumb').forEach(thumb => {
    thumb.addEventListener('click', () => {
      document.getElementById('mainImage').src = thumb.src;
    });
  });

  const unitPrice = <?= json_encode(floatval($product['product_price'])) ?>;
  const quantityInput = document.getElementById('quantity');
  const totalPriceSpan = document.getElementById('totalPrice');

  quantityInput.addEventListener('input', () => {
    let quantity = parseInt(quantityInput.value);
    if (isNaN(quantity) || quantity < 1) {
      quantity = 1;
      quantityInput.value = 1;
    }
    const total = (unitPrice * quantity).toFixed(2);
    totalPriceSpan.innerText = total;
  });

  function addToCart() {
    const product = {
      id: <?= json_encode($product['product_id']) ?>,
      name: <?= json_encode($productName) ?>,
      price: unitPrice,
      quantity: parseInt(quantityInput.value),
      image: document.getElementById('mainImage').src
    };

    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const existing = cart.find(item => item.id === product.id);
    if (existing) {
      existing.quantity += product.quantity;
    } else {
      cart.push(product);
    }
    localStorage.setItem('cart', JSON.stringify(cart));
    alert('Added to cart!');
  }
</script>

</body>
</html>
