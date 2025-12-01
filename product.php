<?php
session_start();

// Load products from JSON
$jsonFile = "products.json"; // file is in the same folder
$products = file_exists($jsonFile) ? json_decode(file_get_contents($jsonFile), true) : [];

// Get product ID from URL (e.g. product.php?id=tree-of-life)
$id = isset($_GET['id']) ? $_GET['id'] : null;
$product = null;

// Find product by slug
if ($id && !empty($products)) {
    foreach ($products as $p) {
        $slug = strtolower(str_replace(' ', '-', $p['name']));
        if ($slug === $id) {
            $product = $p;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>
    <?php echo $product ? $product['name'] : "Product Not Found"; ?> | Legacy Store
  </title>
  <link rel="stylesheet" href="../css/store.css">
  <script src="../js/store.js" defer></script>
</head>
<body>
  <div class="product-container">
    <?php if ($product): ?>
      <h1 class="product-title"><?php echo $product['name']; ?></h1>
      <div class="gallery">
        <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
      </div>
      <div class="product-details">
        <p><?php echo $product['description']; ?></p>
        <?php if (!empty($product['dimensions'])): ?>
          <p><strong>Dimensions:</strong> <?php echo $product['dimensions']; ?></p>
        <?php endif; ?>
        <?php if (!empty($product['color'])): ?>
          <p><strong>Color:</strong> <?php echo $product['color']; ?></p>
        <?php endif; ?>
        <p class="price">$<?php echo number_format($product['price'], 2); ?></p>

        <!-- Add to Cart Form -->
        <form method="post" action="../cart.php">
          <input type="hidden" name="id" value="<?php echo $id; ?>">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="add-to-cart-btn">Add to Cart</button>
        </form>
      </div>
      <div class="back-link">
        <a href="../store.php">← Back to Store</a>
      </div>
    <?php else: ?>
      <h1>Product Not Found</h1>
      <p>Sorry, this product doesn’t exist. Return to the <a href="../store.php">store page</a>.</p>
    <?php endif; ?>
  </div>
</body>
</html>