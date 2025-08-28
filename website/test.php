<?php 
$conn = new mysqli("localhost", "root", "", "buyit");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the last 4 recent products
$sql = "SELECT * FROM `products` ORDER BY product_id DESC LIMIT 4";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<div class="product-card">
                <img src="'.$row['product_image'].'" alt="'.$row['product_name'].'" class="product-image">
                <h3 class="product-name">'.$row['product_name'].'</h3>
                <p class="product-price">$'.$row['product_price'].'</p>
                <a href="product.php?id='.$row['product_id'].'" class="view-details-button">View Details</a>
              </div>';
    }
} else {
    echo "No products found.";
}

$conn->close();
?>
