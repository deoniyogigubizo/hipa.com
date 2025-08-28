<?php
// DB connection
$conn = new mysqli("localhost", "root", "", "buyit");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("❌ No data received.");
}

// Collect form data safely
$name        = trim($_POST['product_name']);
$category    = trim($_POST['product_category']);
$price       = floatval($_POST['product_price']);
$old_price   = isset($_POST['product_old_price']) ? floatval($_POST['product_old_price']) : null;
$description = ($_POST['product_description']);
$location    = trim($_POST['product_location']);
$country_code = $_POST['country_code'] ?? '';
$seller_tel  = $_POST['seller_tel'] ?? '';

// Validate country code
$valid_codes = ['+250', '+254', '+255', '+256', '+257', '+211'];
if (!in_array($country_code, $valid_codes)) {
    die("❌ Invalid country code selected.");
}

// Clean seller phone number (remove anything except digits)
$seller_tel = preg_replace('/\D/', '', $seller_tel);
if (empty($seller_tel)) {
    die("❌ Seller phone number is invalid.");
}

// Compose full phone number with country code (no duplicate +)
$full_phone = $country_code . $seller_tel;

// Validate images
if (!isset($_FILES['product_images'])) {
    die("❌ No images uploaded.");
}

$imageFiles = $_FILES['product_images'];
$imageCount = count($imageFiles['name']);
if ($imageCount < 1) {
    die("❌ Please upload at least one image.");
}

$upload_success = false;

for ($i = 0; $i < $imageCount; $i++) {
    $imageName = basename($imageFiles['name'][$i]);
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    $uniqueName = uniqid() . "_" . preg_replace("/[^a-zA-Z0-9_\.-]/", "_", $imageName);
    $targetPath = $targetDir . $uniqueName;

    $tmpName = $imageFiles['tmp_name'][$i];
    $fileType = strtolower(pathinfo($targetPath, PATHINFO_EXTENSION));

    // Validate file type
    if (!in_array($fileType, ['jpg', 'jpeg', 'png', 'gif'])) {
        echo "❌ Unsupported file type: $fileType for file $imageName<br>";
        continue;
    }

    // Validate file size max 1MB
    if ($imageFiles['size'][$i] > 1000000) {
        echo "❌ File too large: $imageName<br>";
        continue;
    }

    if (move_uploaded_file($tmpName, $targetPath)) {
        // Prepare insert query
        $sql = "INSERT INTO products 
            (product_name, product_category, product_price, country_code, seller_tel, product_old_price, product_description, product_location, product_image) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            echo "❌ Prepare statement error: " . $conn->error . "<br>";
            continue;
        }
        $stmt->bind_param(
            "ssdssdsss",
            $name,
            $category,
            $price,
            $country_code,
            $full_phone,
            $old_price,
            $description,
            $location,
            $targetPath
        );

        if ($stmt->execute()) {
            echo "✅ Image '$imageName' uploaded and product saved.<br>";
            $upload_success = true;
        } else {
            echo "❌ Database error: " . $stmt->error . "<br>";
        }
        $stmt->close();
    } else {
        echo "❌ Failed to upload '$imageName'<br>";
    }
}

if ($upload_success) {
    echo '<div style="margin-top:30px; font-family:sans-serif;">
        <p style="font-size:18px;">✔ Do you want to add another product?</p>
        <form method="get" action="add_product.php" style="display:inline-block;">
            <button type="submit" style="padding:10px 20px; font-size:16px; background-color:#007bff; color:white; border:none; border-radius:6px; cursor:pointer;">➕ Add Another Product</button>
        </form>
        &nbsp;
        <form method="get" action="indexed.php" style="display:inline-block;">
            <button type="submit" style="padding:10px 20px; font-size:16px; background-color:#28a745; color:white; border:none; border-radius:6px; cursor:pointer;">🏠 Go to Home</button>
        </form>
    </div>';
} else {
    echo "❌ No product was saved due to errors above.";
}

$conn->close();
?>
