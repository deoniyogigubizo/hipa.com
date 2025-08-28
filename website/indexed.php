<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hipa.com</title>
    <link rel="icon" type="image/png" href="image/chart-icon.png">
    <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.css">

    <link rel="stylesheet" href="index1.css">
    <link href="https://fonts.googleapis.com/css2?family=Lato&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
   
    
</head>
<body>

<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "buyit");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Sanitize inputs
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$categories = isset($_GET['category']) ? $_GET['category'] : [];

$categoryCondition = "";
if (!empty($categories) && is_array($categories)) {
    $escapedCats = array_map(function ($cat) use ($conn) {
        return "'" . $conn->real_escape_string($cat) . "'";
    }, $categories);
    $categoryCondition = "AND product_category IN (" . implode(',', $escapedCats) . ")";
}

// Build query
$sql = "SELECT * FROM products WHERE 1";
if (!empty($search)) {
    $sql .= " AND (product_name LIKE '%$search%' OR product_description LIKE '%$search%')";
}
if (!empty($categoryCondition)) {
    $sql .= " $categoryCondition";
}
$result = $conn->query($sql);
?>

    <nav>
        <div class="name">
            <p>🛒 Hipa.com</p>
            <p class="account">
                <a href="login.php">💆‍♂️ Login |</a> 
                <a href="seller_signup.php" class="reg">register</a>
            </p>
        </div>
        <div class="app">
            <p>&nbsp; 📱&nbsp;&nbsp; use app</p>
            <p>language</p>
        </div>
    </nav>
    <div class="navigate">
        <div class="bars">
            <i class="fas fa-bars"></i>
        </div>
        <div class="logo">
            <p class="big">  Hipa</p>
            <p class="small">affordable & adorable</p>
        </div>
        <div class="search">
            <i class="fa-solid fa-magnifying-glass"></i><input type="search" name="search" id="search" placeholder=" What are you looking for?..">
            <input type="button" value="Search" id="sch" class="search-btn">
        </div>
        <div class="accounts">
            <div class="cart">
                <a href="#"><i class="fa-solid fa-cart-shopping"></i> Cart></a>
            </div>
            <div class="profile">
                    <p class="account">
                <a href="login.php" class="lgn"><i class="fa-solid fa-user"></i> Login |</a> 
                <a href="seller_signup.php" class="reg">register</a>
            </p>
                </i>
        </div>
    </div>
    <div class="main">
        <div class="category">
            <div class="title">
                <p  style="display: flex;">
                <i class="fas fa-bars"></i>shop by category</p>
                </p>
            </div>
            <div class="list">
                <div class="cat">
                <i class="fa-solid fa-house"></i>
                <p>Home tools</p>
            </div>
            <div class="cat">
                <i class="fa-solid fa-tv"></i>
                <p>Electronics</p>
            </div>
            <div class="cat">
                <i class="fa-solid fa-tshirt"></i>
                <p>Clothing</p>
            </div>
            <div class="cat">
                <i class="fa-solid fa-mobile-screen-button"></i>
                <p>Mobiles</p>
            </div>
            <div class="cat">
                <i class="fa-solid fa-laptop"></i>
                <p>Laptops</p>
            </div>
            <div class="cat">
                <i class="fa-solid fa-couch"></i>
                <p>Furniture</p>
            </div>
            <div class="cat">
                <i class="fa-solid fa-utensils"></i>
                <p>Kitchen</p>
                </div>
            <div class="cat">
                <i class="fa-solid fa-heart"></i>
                <p>Health& Beauty</p>
                </div>
            <div class="cat">
                <i class="fa-solid fa-gamepad"></i>
                <p>gamepad</p>
                </div>
            <div class="cat">
                <i class="fa-solid fa-book"></i>
                <p>Books</p>
                </div>
            <div class="cat">  
                <i class="fa-solid fa-baby"></i>
                <p>Baby&kids</p>
            </div>
                
        </div>
        <div class="quick-link">
            <div class="quick-links">
                <div class="add"  id="add">
                    <i class="fa-solid fa-plus"></i> <p>add your's</p>
                </div>
                <script>
                    document.getElementById('add').addEventListener('click', function() {
                        window.location.href = 'add_product.php';
                    });
                    document.getElementById('add2').addEventListener('click', function() {
                        window.location.href = 'add_product.php';
                    });
                </script>
                <div class="tous">
                    <p id="aboutus"><i class="fa-solid fa-info-circle"></i> about us</p>
                    <p id="contactus"></a><i class="fa-solid fa-phone"></i> contact us</p>
                </div>
                <script>
                    document.getElementById('aboutus').addEventListener('click', function() {
                        window.location.href = 'aboutus.php';
                    });

                    document.getElementById('contactus').addEventListener('click', function() {
                        window.location.href = 'contactus.php';
                    });
                </script>
            </div>

            <div class="animation">
                <div class="image">                                                                                                                                                                                                                     
                    <img id="animation">
                    <p class="motive"> Your product our vision
                        <small>we deliver on factory price
                        </small>
                    </p>
                    <div class="shoping"><a href="#main1">go shoping >></a></div>
                </div>
            </div>
            <div class="goto">
                
                <div class="add">
                    <img src="image/accesoirs.PNG" alt="image">
                </div>
                <div class="add">
                    <img src="image/womens.PNG" alt="image">
                </div>
                <div class="add"><p id="add2"> + new from u</p></div>
                <div class="add">
                    <img src="image/phone.PNG" alt="image">
                </div>
                

            </div>

        
        <div class="describe">
            <div class="logo">
                🛒
            </div>
            <div class="p">
                wecome on HiPa
            </div>
            <div class="account">
                <!-- account deatails -->
                 <div class="accdetail">
                    <p>you're missing some element try login and achieve it</p>
                 </div> 
                <div class="button" id="login">login</div>
                <div class="button" id="register">register</div>
                
            </div>
            <script>
                document.getElementById('login').addEventListener('click', function() {
                    window.location.href = 'login.php';
                });

                document.getElementById('register').addEventListener('click', function() {
                    window.location.href = 'seller_signup.php';
                });
            </script>
            <div class="descriptioning">
                <div class="words">
                    <i class="fas fa-credit-card"></i>
                    <p>safe payments</p>
                    <small><p>secure payment methods</p> </small>
                </div>
                <div class="words">
                    <img src="https://flagcdn.com/w80/rw.png" alt="Rwanda Flag" width="40" />
                    <p>national delivery</p>
                    <small><p>delivery in all districts</p> </small>
                </div>
                <div class="words">
                    <i class="fas fa-handshake"></i>
                    <p>partenship</p>
                    <small> <p>we make your product known</p> </small>
                </div>
                <div class="words">
                    <i class="fas fa-money-bill-wave"></i>
                    <p>affordable</p>
                    <small><p>your product our vision</p> </small>
                </div>
            </div>
        </div>  
        </div>
    


    <!-- body    -->
<div class="rwanda">
    <p>✨good deals on factory price✨</p>
    <img src="image/IMG_20250803_011448.jpg" alt="rwanda">
</div>
<div class="onsale">
  <!-- Notify Banner -->
  <div class="notify">
    <div class="lines">
      <div class="line"></div>
      <div class="line"></div>
    </div>
    <div class="notify-text">
      <p>
        <strong>On-demand Product</strong><br>
        <small>Best offer on this product</small>
      </p>
    </div>
  </div>

  <!-- Products Grid -->
  <div class="products-grid">
    <?php
    // Get the last 8 recent products
    $sqll = "SELECT * FROM `products` ORDER BY product_id DESC LIMIT 12";
    $result = $conn->query($sqll);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '
            <div class="product-card">
              <img src="'.$row['product_image'].'" alt="'.$row['product_name'].'">
              <div class="descr">
                <h3>'.$row['product_name'].'</h3>
                <p class="price">Rwf '.$row['product_price'].'</p>
                <a href="product.php?id='.$row['product_id'].'" class="btn">More..</a>
              </div>
            </div>';
        }
    }
    ?>
  </div>
</div>

<style>
/* Container */
.onsale {
  width: 100%;
  margin: 300% auto;
  font-family: Arial, sans-serif;
  height: 0%;
}

/* Notify Banner */
.notify {
  display: flex;
  align-items: center;
  background: #f9f9f9;
  border: 1px solid #ddd;
  padding: 10px;
  border-radius: 10px;
  margin-bottom: 5px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  height: 50px;
}
.notify .lines {
  display: flex;
  flex-direction: column;
  margin-right: 15px;
}
.notify .line {
  width: 6px;
  height: 20px;
  background: #007bff;
  border-radius: 4px;
  margin-bottom: 4px;
}
.notify-text p {
  margin: 0;
  font-size: 26px;
  width: 200%
}
.notify-text small {
  color: #666;
    font-size: 14px;
}

/* Products Grid */
.products-grid {
  display: grid;
  grid-template-columns: repeat(6, minmax(220px, 1fr));
  gap: 20px;
  height: 450px;
  scale: 0.8;
}
.product-card {
  border: 1px solid #ddd;
  border-radius: 12px;
  overflow: hidden;
  background: #fff;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.product-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 4px 14px rgba(0,0,0,0.15);
}
.product-card img {
  width: 60%;   
  height: 80px;
  object-fit: cover;
}
.descr {
  padding: 12px;
  text-align: center;
}
.descr h3 {
  font-size: 16px;
  margin: 8px 0;
  color: #333;
  text-align: center;
}
.descr .price {
  font-weight: bold;
  color: #007bff;
  margin-bottom: 10px;
}
.descr .btn {
  display: inline-block;
  padding: 6px 12px;
  border-radius: 6px;
  background: #007bff;
  color: #fff;
  text-decoration: none;
  font-size: 14px;
  transition: background 0.2s;
}
.descr .btn:hover {
  background: #0056b3;
}
/* Standard mobile */
@media screen and (max-width: 375px) {
    *{
        max-width: 375px;
        margin: 0;
    }
  body {
     font-size: 15px;
     max-width: 375px;
    } 
    .onsale{
     margin-top: 680px;
     margin-left: -100px;
    }
    .onsale .notify{
     scale: 0.9;
     width: 65%;
    }
    .onsale .notify .notify-text p{
        margin-left: -40px;
    }
    .onsale .products-grid {
        margin-left: -20px;
        margin-top: -30px;
        width: 500px;
        overflow: scroll;
        height: 430px;
        
    }
    .onsale .products-card{
        padding-left: -40px;
    }



}
</style>
<div class="more" style="text-align:center; margin:20px 0;">
  <a href="login.php" 
     style="display:inline-block; position: absolute; padding:10px 20px; 
            color:#222; text-decoration:none; border-radius:5px; border:1px solid #222; 
            background:#f9f9f9;
            font-weight:600; transition:0.3s; top: 195%; right:0%; transform:translateX(50%); scale: 0.9 ;
           
}">
    View More..
  </a>
</div>


<!-- Product Area -->
<div class="main1" id="main1">
    <div class="start">
        <p>On Salles Product</p>
        <small>your product our vision</small>
    </div>
    <div class="holder">
        <div class="fillter">
            <p class="p1">Filter option</p>
            <div class="fillter-item">
                <p>Category</p>
                <?php
                $allCategories = ['Home tools', 'Electronics', 'clothing', 'mobiles', 'Laptops', 'Furniture', 'kitcken', 'health & beauty', 'gamepad', 'books', 'baby&kids'];
                foreach ($allCategories as $cat):
                    $isChecked = in_array($cat, $categories) ? 'checked' : '';
                    $safeId = strtolower(str_replace([' ', '&'], ['-', 'and'], $cat));
                ?>
                    <div class="checkbox">
                        <input type="checkbox" name="category[]" id="<?= $safeId ?>" value="<?= htmlspecialchars($cat) ?>" <?= $isChecked ?>>
                        <label for="<?= $safeId ?>"><?= htmlspecialchars($cat) ?></label>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="price">
                <p>Price</p><br>
                <div class="inputs">
                    <label for="min-price">Min</label>
                    <input type="number" name="min-price" id="min-price" placeholder="Min price"><br>
                    <label for="max-price">Max</label>
                    <input type="number" name="max-price" id="max-price" placeholder="Max price">
                </div>
            </div>

            <div class="apply">
                <button type="submit" class="search-btn">Apply Filters</button>
            </div>
        </div>

        <div class="product">
            <?php 
            $sql = "SELECT * FROM products";
            $result = $conn->query($sql);
            if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="item">
                        <a  class ="proo" href="product.php?product_id=<?= urlencode($row['product_id']) ?>">
                            <style>
                                .proo{
                                    margin: 0;
                                    padding: 0;
                                }
                            </style>
                        <img src="<?= htmlspecialchars($row['product_image']) ?>" alt="Product" class="image">
                            
                        <p style="color:#000; font-size:17px; font-weight:600">
                            <?= htmlspecialchars($row['product_name']) ?>
                            <small style="float:right; color:#a00000dc">&#9733; 4.6</small>
                        </p>

                        <p class="description"><?= htmlspecialchars($row['product_description']) ?></p>

                        <p class="price" style="font-weight: 900 ;">
                            Rwf <?= number_format($row['product_price']) ?>
                            <?php if (!empty($row['product_old_price'])): ?>
                                <small style="text-decoration:line-through; color:#999;">
                                    Rwf <?= number_format($row['product_old_price']) ?>
                                </small>
                            <?php endif; ?>
                        </p>

                        <div class="buttons">
                            <button class="btn cart-btn">🛒+</button>
                            <a href="product.php?product_id=<?= urlencode($row['product_id']) ?>" class="btn details-btn">More..</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No products found matching your search/filter.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<footer>
  <div class="footer-top">
    <div class="feature">
      <i class="fas fa-undo"></i>
      <div>
        <h4>Money Guarantee</h4>
        <p>Within 30 days for an exchange</p>
      </div>
    </div>
    <div class="feature">
      <i class="fas fa-headset"></i>
      <div>
        <h4>Online Support</h4>
        <p>24 hours a day, 7 days a week</p>
      </div>
    </div>
    <div class="feature">
      <i class="fas fa-credit-card"></i>
      <div>
        <h4>Flexible Payment</h4>
        <p>Pay with multiple credit cards</p>
      </div>
    </div>
  </div>

  <div class="footer-columns">
    <div class="column">
      <h4>Category</h4>
      <ul>
        <li>Home</li>
        <li>Workplace</li>
        <li>Electronics</li>
        <li>Clothing</li>
        <li>Discount</li>
      </ul>
    </div>
    <div class="column">
      <h4>Company Services</h4>
      <ul>
        <li>About us</li>
        <li>Contact</li>
        <li>Delivery Information</li>
        <li>Privacy Policy</li>
        <li>Terms & Conditions</li>
      </ul>
    </div>
    <div class="column">
      <h4>Subscribe to Our Newsletter</h4>
      <p>Enter your email address to be the first to know about new collections.</p>
      <form class="newsletter">
        <input type="email" placeholder="Your Email" />
        <button type="submit"><i class="fas fa-chevron-right"></i></button>
        

      </form>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© 2025 Hipa.com All rights are reserved</p>
    <div class="social-icons">
      <i class="fab fa-facebook-f"></i>
      <i class="fab fa-twitter"></i>
      <i class="fab fa-instagram"></i>
    </div>
  </div>
</footer>


<!-- Scripts -->
<script src="hipa.js"></script>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>


<div class="bottom-nav">
  <a href="#"><i class="fa-solid fa-house"></i> Home</a>
  <a href="category.php"><i class="fa-solid fa-bars"></i> Category</a>
  <a href="cart.html"><i class="fa-solid fa-cart-shopping"></i> Cart</a>
  <a href="#myhipa"><i class="fa-solid fa-user"></i> MyHipa</a>
</div>

</body>
</html>
