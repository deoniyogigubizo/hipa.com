<?php
session_start();

// Database connection setup
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "buyit";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get product ID from URL
$id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
if (!$id) {
    die("Invalid product ID.");
}

// Fetch main product
$sql = "SELECT * FROM products WHERE product_id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Product not found.");
}
$product = $result->fetch_assoc();

// Sanitize output
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES);
}

// Prepare WhatsApp info
$whatsapp_message = urlencode("Hi, I am interested in the product: {$product['product_name']} priced at \${$product['product_price']}.");
$whatsapp_phone = preg_replace('/\D+/', '', $product['seller_tel']);

// Fetch related products from same category (limit 4)
$related = [];
$sql_related = "SELECT * FROM products WHERE product_category = ? AND product_id != ? LIMIT 4";
$stmt_related = $conn->prepare($sql_related);
$stmt_related->bind_param("si", $product['product_category'], $id);
$stmt_related->execute();
$res_related = $stmt_related->get_result();
while ($row = $res_related->fetch_assoc()) {
    $related[] = $row;
}

// Handle reviews stored in session (for demo purposes)
if (!isset($_SESSION['reviews'])) {
    $_SESSION['reviews'] = [];
}

$reviewsKey = "product_{$id}_reviews";
if (!isset($_SESSION[$reviewsKey])) {
    $_SESSION[$reviewsKey] = [];
}

// Add review form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_text'])) {
    $new_review = trim($_POST['review_text']);
    if ($new_review !== '') {
        $_SESSION[$reviewsKey][] = $new_review;
        header("Location: product_view.php?product_id=$id#reviews");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?= e($product['product_name']) ?> - Product Page</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
<style>
  body {
    font-family: 'Poppins', sans-serif;
    margin: 0; padding: 0; background: #fafafa; color: #333;
  }
  header {
    background: #fff;
    border-bottom: 1px solid #ddd;
    padding: 10px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 100;
  }
  .back-icon {
    font-size: 28px;
    cursor: pointer;
    user-select: none;
    color: #444;
    text-decoration: none;
    margin-right: 20px;
  }
  .logo-container {
    display: flex;
    align-items: center;
    flex: 1;
  }
  .cart-container {
    display: flex;
    align-items: center;
    font-weight: 700;
    font-size: 24px;
    color: #333;
    font-family: 'Poppins', sans-serif;
  }
  .cart-container .cart-icon {
    font-size: 32px;
    margin-right: 8px;
  }
  .cart-container .hipa-text {
    font-weight: 900;
    font-size: 28px;
    color: #333;
    margin-right: 8px;
  }
  .cart-container .tagline {
    font-weight: 400;
    font-size: 14px;
    color: #555;
    font-style: italic;
  }
  .cart-count {
    background: red;
    border-radius: 50%;
    padding: 4px 10px;
    font-weight: 700;
    font-size: 0.9em;
    margin-left: 12px;
    color: white;
    min-width: 24px;
    text-align: center;
  }

  .container {
    max-width: 1100px;
    margin: 20px auto;
    display: flex; flex-wrap: wrap; gap: 30px; padding: 0 15px;
  }
  .product-gallery {
    flex: 1 1 350px;
  }
  .product-info {
    flex: 1 1 500px;
  }
  .thumbnails {
    display: flex; gap: 10px; margin-bottom: 15px;
  }
  .thumbnails img {
    width: 70px; height: 70px; object-fit: cover;
    cursor: pointer;
    border: 2px solid transparent;
    border-radius: 6px;
    transition: border-color 0.3s ease;
  }
  .thumbnails img.active,
  .thumbnails img:hover {
    border-color: #000;
  }
  .main-image img {
    width: 100%; max-width: 450px; border-radius: 10px;
    object-fit: contain;
  }
  .price {
    font-size: 24px; margin-top: 10px;
  }
  .old {
    text-decoration: line-through; color: gray; margin-left: 15px; font-size: 18px;
  }
  .offer {
    color: red; font-weight: 700; margin: 10px 0 20px;
  }
  label {
    font-weight: 600;
    display: block;
    margin-top: 15px;
  }
  input[type=number] {
    width: 70px;
    padding: 6px 10px;
    font-size: 16px;
    margin-top: 5px;
  }
  .total-price {
    font-weight: 700;
    color: green;
    margin-top: 15px;
    font-size: 20px;
  }
  .whatsapp-btn {
    display: inline-flex;
    align-items: center;
    text-decoration: none;
    color: white;
    background: #25D366;
    padding: 12px 20px;
    border-radius: 8px;
    margin-top: 25px;
    font-weight: 600;
    transition: background-color 0.3s ease;
  }
  .whatsapp-btn:hover {
    background: #1ebe5a;
  }
  .whatsapp-btn img {
    width: 24px; height: 24px; filter: invert(1);
    margin-right: 10px;
  }
  .add-to-cart {
    background: black;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 14px 30px;
    font-size: 18px;
    cursor: pointer;
    margin-top: 20px;
    transition: background-color 0.3s ease;
  }
  .add-to-cart:hover {
    background: #222;
  }
  .related-products {
    max-width: 1100px;
    margin: 40px auto;
    padding: 0 15px;
  }
  .related-products h3 {
    font-weight: 700;
    margin-bottom: 20px;
  }
  .related-list {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
  }
  .related-item {
    flex: 1 1 200px;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 0 10px rgba(0,0,0,0.05);
    cursor: pointer;
    transition: box-shadow 0.3s ease;
    text-decoration: none;
    color: inherit;
  }
  .related-item:hover {
    box-shadow: 0 0 14px rgba(0,0,0,0.12);
  }
  .related-item img {
    width: 100%;
    height: 140px;
    object-fit: cover;
    display: block;
  }
  .related-item p {
    padding: 10px 15px;
    margin: 0;
  }
  #reviews {
    max-width: 1100px;
    margin: 40px auto 60px auto;
    padding: 0 15px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 0 8px rgba(0,0,0,0.07);
  }
  #reviews h3 {
    margin-top: 0;
    font-weight: 700;
  }
  #reviews form textarea {
    width: 100%;
    min-height: 80px;
    padding: 10px;
    font-size: 16px;
    border-radius: 6px;
    border: 1px solid #ccc;
    resize: vertical;
  }
  #reviews form button {
    margin-top: 10px;
    background: #000;
    color: white;
    border: none;
    border-radius: 6px;
    padding: 10px 20px;
    cursor: pointer;
    font-size: 16px;
  }
  #reviews ul {
    list-style: none;
    padding-left: 0;
    margin-top: 20px;
  }
  #reviews ul li {
    padding: 10px 15px;
    border-bottom: 1px solid #eee;
  }
  footer {
    background: #222;
    color: white;
    text-align: center;
    padding: 20px;
  }
  footer a {
    color: #e74c3c;
    text-decoration: none;
    font-weight: 600;
  }
</style>
</head>
<body>

<header>
  <a href="indexed.php" class="back-icon" title="Back to Home">&#8592;</a>
  <div class="logo-container">
    <div class="cart-container" aria-label="Site Logo">
      <span class="cart-icon" aria-hidden="true">&#128722;</span>
      <span class="hipa-text">HiPa</span>
      <span class="tagline">affordable &amp; adorable</span>
    </div>
  </div>
  <div>
    Cart: <span id="cartCount" class="cart-count" aria-live="polite" aria-atomic="true">0</span>
  </div>
</header>

<div class="container">
  <div class="product-gallery">
    <div class="thumbnails" id="thumbnails">
      <img src="<?= e($product['product_image']) ?>" alt="Thumbnail" class="active" />
      <!-- Add more thumbnails here if you have -->
    </div>
    <div class="main-image">
      <img id="mainImage" src="<?= e($product['product_image']) ?>" alt="<?= e($product['product_name']) ?>" />
    </div>
  </div>

  <div class="product-info">
    <h2><?= e($product['product_name']) ?></h2>

    <p class="price">
      $<span id="unitPrice"><?= number_format($product['product_price'], 2) ?></span>
      <?php if (!empty($product['product_old_price'])): ?>
        <span class="old">$<?= number_format($product['product_old_price'], 2) ?></span>
      <?php endif; ?>
    </p>

    <?php if (!empty($product['product_category'])): ?>
      <p class="offer">Special offer on <?= e($product['product_category']) ?></p>
    <?php endif; ?>

    <label>Description:</label>
    <p><?= nl2br(e($product['product_description'])) ?></p>

    <label>Location:</label>
    <p><?= e($product['product_location']) ?></p>

    <label>Quantity:</label>
    <input type="number" id="quantity" value="1" min="1" />

    <p class="total-price">Total Price: $<span id="totalPrice"><?= number_format($product['product_price'], 2) ?></span></p>

    <a href="https://wa.me/<?= e($whatsapp_phone) ?>?text=<?= $whatsapp_message ?>" target="_blank" class="whatsapp-btn" rel="noopener noreferrer">
      <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/whatsapp.svg" alt="WhatsApp" />
      Contact Seller on WhatsApp
    </a>

    <button class="add-to-cart" onclick="addToCart()">Add to Cart</button>
  </div>
</div>

<!-- Related products -->
<div class="related-products container">
  <h3>Related Products in <?= e($product['product_category']) ?></h3>
  <div class="related-list">
    <?php if (empty($related)): ?>
      <p>No related products found.</p>
    <?php else: ?>
      <?php foreach ($related as $r): ?>
        <a href="product_view.php?product_id=<?= e($r['product_id']) ?>" class="related-item" title="<?= e($r['product_name']) ?>">
          <img src="<?= e($r['product_image']) ?>" alt="<?= e($r['product_name']) ?>" />
          <p><?= e($r['product_name']) ?></p>
          <p>$<?= number_format($r['product_price'], 2) ?></p>
        </a>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<!-- Reviews -->
<div id="reviews" class="container">
  <h3>Customer Reviews</h3>

  <?php if (!empty($_SESSION[$reviewsKey])): ?>
    <ul>
      <?php foreach ($_SESSION[$reviewsKey] as $review): ?>
        <li><?= e($review) ?></li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p>No reviews yet. Be the first to review this product!</p>
  <?php endif; ?>

  <form method="POST" action="#reviews">
    <label for="review_text">Add a Review:</label>
    <textarea id="review_text" name="review_text" required></textarea>
    <button type="submit">Submit Review</button>
  </form>
</div>

<footer>
  &copy; <?= date('Y') ?> Hipa.com | <a href="indexed.php">Back to Home</a>
</footer>

<script>
// Image thumbnail switching
document.querySelectorAll('#thumbnails img').forEach(img => {
  img.addEventListener('click', () => {
    document.querySelectorAll('#thumbnails img').forEach(i => i.classList.remove('active'));
    img.classList.add('active');
    document.getElementById('mainImage').src = img.src;
  });
});

// Quantity and total price update
document.getElementById('quantity').addEventListener('input', function() {
  let qty = parseInt(this.value);
  if (isNaN(qty) || qty < 1) {
    qty = 1;
    this.value = 1;
  }
  const unitPrice = parseFloat(document.getElementById('unitPrice').textContent);
  const total = (qty * unitPrice).toFixed(2);
  document.getElementById('totalPrice').textContent = total;
});

// Add to Cart and update cart count in header
function addToCart() {
  const id = <?= $id ?>;
  const name = <?= json_encode($product['product_name']) ?>;
  const price = <?= (float)$product['product_price'] ?>;
  const image = <?= json_encode($product['product_image']) ?>;
  const quantity = parseInt(document.getElementById('quantity').value);

  let cart = JSON.parse(localStorage.getItem('cart')) || [];
  const existing = cart.find(item => item.id === id);

  if (existing) {
    existing.quantity += quantity;
  } else {
    cart.push({ id, name, price, image, quantity });
  }

  localStorage.setItem('cart', JSON.stringify(cart));
  updateCartCount();
  alert('Added to cart!');
}

// Update cart count display
function updateCartCount() {
  let cart = JSON.parse(localStorage.getItem('cart')) || [];
  let totalQty = cart.reduce((acc, item) => acc + item.quantity, 0);
  document.getElementById('cartCount').textContent = totalQty;
}

document.addEventListener('DOMContentLoaded', updateCartCount);
</script>

</body>
</html>
