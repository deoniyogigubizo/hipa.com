<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hipa.com</title>
    <link rel="stylesheet" href="index6.css">
    <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.css">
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
        <div class="logo">
            <p class="big">  Hipa</p>
            <p class="small">affordable & adorable</p>
        </div>
        <div class="search">
            <i class="fa-solid fa-magnifying-glass"></i><input type="search" name="search" id="search" placeholder=" What are you looking for?..">
            <input type="button" value="Search" class="search-btn">
        </div>
        <div class="accounts">
            <div class="cart">
                <a href="#"><i class="fa-solid fa-cart-shopping"></i> Cart></a>
            </div>
            <div class="profile">
                    <p class="account">
                <a href="#"><i class="fa-solid fa-user"></i> Login |</a> 
                <a href="#" class="reg">register</a>
            </p>
                </i>
        </div>
    </div>
    <div class="main">
        <div class="category">
            <div class="title">
                <p  style="display: flex;"
                    <p> <i class="fas fa-bars"></i>shop by category</p>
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
                <div class="add">
                    <i class="fa-solid fa-plus"></i> <p>add your's</p>
                </div>
                <div class="tous">
                    <p><i class="fa-solid fa-info-circle"></i> about us</p>
                    <p><i class="fa-solid fa-phone"></i> contact us</p>
                </div>
            </div>
            <div class="animation">
                <div class="image">                                                                                                                                                                                                                     
                    <img id="animation">
                    <p> Your product our vision
                        <small>we are here to help with your needs <br>
                            your product our vision
                        </small>
                    </p>
                </div>
            </div>
            <div class="goto">
                <div class="add">
                     <i class="fa-solid fa-plus"></i><p> + add your new product</p>
                    <img src="image/not2.png" alt="notification">
                </div>
                <div class="add">
                    <img src="image/accesoirs.PNG" alt="image">
                </div>
                <div class="add">
                    <img src="image/womens.PNG" alt="image">
                </div>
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
                <div class="button">login</div>
                <div class="button">register</div>
            </div>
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

    
        <div class="body">
            <div class="content">
                <h3>Today's Deal</h3>
                <p>✨ Get it on factory price ✨</p>
            </div>
        <div class="holder">
            <div class="fillter">
                <p class="p1">Filter option</p>
                <div class="fillter-item">
                    <p>Category</p>
                        <div class="ckeckbox">
                        <input type="checkbox" name="category" id="all" checked>
                        <label for="all">All</label><br>
                        </div>
                        <div class="checkbox">
                        <input type="checkbox" name="category" id="home-tools">
                        <label for="home-tools">Home tools</label><br>
                        </div>
                        <div class="checkbox">
                        <input type="checkbox" name="category" id="Electronics">
                        <label for="Electronics">Electronics</label><br>
                        </div>
                        <div class="checkbox">
                        <input type="checkbox" name="category" id="clothing">
                        <label for="clothing">clothing</label><br>
                        </div>
                        <div class="checkbox">
                        <input type="checkbox" name="category" id="mobiles">
                        <label for="mobiles">mobiles</label><br>
                        </div>
                        <div class="checkbox">
                        <input type="checkbox" name="category" id="Laptops">
                        <label for="Laptops">Laptops</label><br>
                        </div>
                        <div class="checkbox">
                        <input type="checkbox" name="category" id="Furniture">
                        <label for="Furniture">Furniture</label><br>
                        </div>
                        <div class="checkbox">
                        <input type="checkbox" name="category" id="kitcken">
                        <label for="kitcken">kitcken</label><br>
                        </div>
                        <div class="checkbox">
                        <input type="checkbox" name="category" id="health-beauty">
                        <label for="health-beauty">health & beauty</label><br>
                        </div>
                        <div class="checkbox">
                        <input type="checkbox" name="category" id="gamepad">
                        <label for="gamepad">gamepad</label><br>
                        </div>
                        <div class="checkbox">
                        <input type="checkbox" name="category" id="books">
                        <label for="books">books</label><br>
                        </div>
                        <div class="checkbox">
                        <input type="checkbox" name="category" id="baby-kids">
                        <label for="baby-kids">baby&kids</label><br>
                        </div>
                        <div class="checkbox">

                    </div>
                </div>
                <div class="price">
                    <p>price</p><br>
                    <div class="inputs">
                        &nbsp;&nbsp;&nbsp;&nbsp;<label for="min-price">min</label>
                            <input type="number" name="min-price" id="min-price" placeholder="Min price"><br>
                        <label for="max-price">-&nbsp;&nbsp;max</label>
                        <input type="number" name="max-price" id="max-price" placeholder="Max price">
                    </div>
                </div>
                <div class="map">
                    <p style="display: flex;"><img src="https://flagcdn.com/w80/rw.png" alt="Rwanda Flag" width="25" height="15" /> tracking your order</p>
                    <div class="mapp" id="map">

                    </div>
                </div>



            </div>

                        <div class="buttons">
                            <?php
                            $phone = urlencode($row['seller_tel'] ?? '');
                            $product = urlencode($row['product_name']);
                            $whatsAppLink = "https://wa.me/$phone?text=Hello,%20I'm%20interested%20in%20$product";
                            ?>
                            <button class="btn cart-btn">🛒 Add to Cart</button>
                            <a class="btn whatsapp-btn" href="<?= $whatsAppLink ?>" target="_blank">💬 WhatsApp</a>
                        </div>
                    </div>s
                <p>No products found matching your search/filter.</p>
        </div>


        <div class="scrolling">
            <p class="p1"><</p>
            <p class="p2">.....</p>
            <p class="p1">></p>
        </div>




    <!-- ------------------------------ -->
     <script src="hipa1.js"></script>
     <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
     <script></script>
    </body>
</body>
</html>