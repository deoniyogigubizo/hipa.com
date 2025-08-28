<?php
// db.php (connection)
$conn = new mysqli("localhost", "root", "", "buyit");
if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}

// Handle category & search
$search   = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

// Pagination setup
$limit = 9; // products per page
$page  = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Get all product_ columns dynamically
$columns = [];
$col_result = $conn->query("SHOW COLUMNS FROM products LIKE 'product_%'");
while ($col = $col_result->fetch_assoc()) {
    $columns[] = $col['Field'];
}

// Build SQL query with filters
$where = " WHERE 1=1 ";
if (!empty($category)) {
    $where .= " AND category = '" . $conn->real_escape_string($category) . "'";
}
if (!empty($search)) {
    $where .= " AND (product_name LIKE '%" . $conn->real_escape_string($search) . "%' 
                OR product_description LIKE '%" . $conn->real_escape_string($search) . "%')";
}

// Count total products for pagination
$count_sql = "SELECT COUNT(*) as total FROM products $where";
$count_result = $conn->query($count_sql);
$total_products = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_products / $limit);

// Fetch products dynamically
$sql = "SELECT " . implode(",", $columns) . ", id FROM products $where LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Shop by Category</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body { background: #f8f9fa; font-family: Arial, sans-serif; }
    .category { background: #fff; padding: 15px; border-radius: 10px; margin-bottom: 20px; }
    .category .cat { display: flex; align-items: center; padding: 10px; cursor: pointer; border-radius: 8px; transition: background 0.3s; text-decoration:none; color:#000; }
    .category .cat:hover { background: #f1f1f1; }
    .category .cat i { margin-right: 10px; font-size: 18px; }
    .product-card { border: 1px solid #ddd; border-radius: 10px; padding: 15px; background: #fff; height:100%; display:flex; flex-direction:column; justify-content:space-between; }
    .product-card img { width: 100%; height: 180px; object-fit: cover; border-radius: 8px; }
    .product-card h5 { font-size: 16px; margin: 10px 0; }
    .product-card p { font-size: 14px; color: #555; }
  </style>
</head>
<body class="container py-4">

  <!-- Search Bar -->
  <form method="GET" class="mb-4 d-flex">
    <input type="text" name="search" class="form-control me-2" placeholder="Search products..."
           value="<?php echo htmlspecialchars($search); ?>">
    <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Search</button>
  </form>

  <div class="row">
    <!-- Category Sidebar -->
    <div class="col-md-3 mb-3">
      <div class="category">
        <h5><i class="fas fa-bars"></i> Shop by Category</h5>
        <div class="list">
          <a href="?category=Home tools" class="cat"><i class="fa-solid fa-house"></i> Home Tools</a>
          <a href="?category=Electronics" class="cat"><i class="fa-solid fa-tv"></i> Electronics</a>
          <a href="?category=Clothing" class="cat"><i class="fa-solid fa-shirt"></i> Clothing</a>
          <a href="?category=Mobiles" class="cat"><i class="fa-solid fa-mobile-screen-button"></i> Mobiles</a>
          <a href="?category=Laptops" class="cat"><i class="fa-solid fa-laptop"></i> Laptops</a>
          <a href="?category=Furniture" class="cat"><i class="fa-solid fa-couch"></i> Furniture</a>
          <a href="?category=Kitchen" class="cat"><i class="fa-solid fa-utensils"></i> Kitchen</a>
          <a href="?category=Health& Beauty" class="cat"><i class="fa-solid fa-heart"></i> Health & Beauty</a>
          <a href="?category=Gamepad" class="cat"><i class="fa-solid fa-gamepad"></i> Gamepad</a>
          <a href="?category=Books" class="cat"><i class="fa-solid fa-book"></i> Books</a>
          <a href="?category=Baby&kids" class="cat"><i class="fa-solid fa-baby"></i> Baby & Kids</a>
        </div>
      </div>
    </div>

    <!-- Product Display -->
    <div class="col-md-9">
      <div class="row g-3">
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <div class="col-md-4 col-sm-6">
              <div class="product-card">
                <?php foreach ($columns as $col): ?>
                  <?php if (strpos($col, 'image') !== false): ?>
                    <img src="uploads/<?php echo htmlspecialchars($row[$col]); ?>" alt="Product">
                  <?php elseif (strpos($col, 'price') !== false): ?>
                    <p><strong>$<?php echo htmlspecialchars($row[$col]); ?></strong></p>
                  <?php elseif (strpos($col, 'name') !== false): ?>
                    <h5><?php echo htmlspecialchars($row[$col]); ?></h5>
                  <?php else: ?>
                    <p><?php echo htmlspecialchars($row[$col]); ?></p>
                  <?php endif; ?>
                <?php endforeach; ?>
                <a href="product_view.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary mt-2">View</a>
              </div>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <p>No products found.</p>
        <?php endif; ?>
      </div>

      <!-- Pagination -->
      <?php if ($total_pages > 1): ?>
        <nav class="mt-4">
          <ul class="pagination">
            <?php if ($page > 1): ?>
              <li class="page-item">
                <a class="page-link" href="?category=<?php echo urlencode($category); ?>&search=<?php echo urlencode($search); ?>&page=<?php echo $page-1; ?>">Previous</a>
              </li>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
              <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                <a class="page-link" href="?category=<?php echo urlencode($category); ?>&search=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
              </li>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
              <li class="page-item">
                <a class="page-link" href="?category=<?php echo urlencode($category); ?>&search=<?php echo urlencode($search); ?>&page=<?php echo $page+1; ?>">Next</a>
              </li>
            <?php endif; ?>
          </ul>
        </nav>
      <?php endif; ?>

    </div>
  </div>

</body>
</html>
