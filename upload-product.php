<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $dimensions = $_POST['dimensions'];
    $color = $_POST['color'];
    $category = $_POST['category'];
    $featured = isset($_POST['featured']) ? true : false;

    // Handle image upload
    $targetDir = "products/images/";
    $targetFile = $targetDir . basename($_FILES["image"]["name"]);
    move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);

    // Create slug
    $slug = strtolower(str_replace(' ', '-', $name));

    // Process product attributes (sizes, colors, etc.)
    $attributes = [];
    
    if (isset($_POST['attribute_type']) && is_array($_POST['attribute_type'])) {
        foreach ($_POST['attribute_type'] as $index => $attrType) {
            if (!empty($attrType) && isset($_POST['attribute_values'][$index])) {
                $attrValues = array_filter(array_map('trim', explode(',', $_POST['attribute_values'][$index])));
                
                if (!empty($attrValues)) {
                    $attributeData = [
                        'type' => $attrType,
                        'values' => []
                    ];
                    
                    foreach ($attrValues as $valueIndex => $value) {
                        $valueData = [
                            'name' => $value,
                            'price_modifier' => isset($_POST['price_modifier'][$index][$valueIndex]) ? 
                                floatval($_POST['price_modifier'][$index][$valueIndex]) : 0,
                            'sku' => isset($_POST['sku'][$index][$valueIndex]) ? 
                                $_POST['sku'][$index][$valueIndex] : '',
                            'stock' => isset($_POST['stock'][$index][$valueIndex]) ? 
                                intval($_POST['stock'][$index][$valueIndex]) : null
                        ];
                        $attributeData['values'][] = $valueData;
                    }
                    
                    $attributes[] = $attributeData;
                }
            }
        }
    }

    // Save product data
    $product = [
        "name" => $name,
        "price" => $price,
        "description" => $description,
        "dimensions" => $dimensions,
        "color" => $color,
        "category" => $category,
        "image" => $targetFile,
        "link" => "products/product.php?id=" . $slug,
        "featured" => $featured,
        "attributes" => $attributes,
        "slug" => $slug,
        "created_at" => date('Y-m-d H:i:s')
    ];

    $jsonFile = "products/products.json";
    $products = file_exists($jsonFile) ? json_decode(file_get_contents($jsonFile), true) : [];
    $products[] = $product;
    file_put_contents($jsonFile, json_encode($products, JSON_PRETTY_PRINT));

    echo "✅ Product uploaded successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Upload Product | Legacy Store</title>
  <link rel="stylesheet" href="../css/store.css">
  <style>
    .attribute-section {
      border: 1px solid #ddd;
      padding: 15px;
      margin: 15px 0;
      border-radius: 5px;
      background: #f9f9f9;
    }
    .attribute-values {
      margin-left: 20px;
      padding: 10px;
      background: white;
      border-radius: 3px;
    }
    .value-row {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 10px;
      margin-bottom: 10px;
      align-items: center;
    }
    .add-btn, .remove-btn {
      padding: 5px 15px;
      margin: 5px;
      cursor: pointer;
      border: none;
      border-radius: 3px;
    }
    .add-btn {
      background: #4CAF50;
      color: white;
    }
    .remove-btn {
      background: #f44336;
      color: white;
    }
    .attribute-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 10px;
    }
    input[type="text"], input[type="number"], textarea, select {
      width: 100%;
      padding: 8px;
      margin: 5px 0;
      box-sizing: border-box;
    }
    .quick-size-buttons {
      margin: 10px 0;
    }
    .quick-size-btn {
      padding: 5px 10px;
      margin: 2px;
      background: #2196F3;
      color: white;
      border: none;
      border-radius: 3px;
      cursor: pointer;
    }
  </style>
</head>
<body>
  <h1>Upload New Product</h1>
  <form action="upload-product.php" method="post" enctype="multipart/form-data">
    <label>Product Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Base Price:</label><br>
    <input type="number" step="0.01" name="price" required><br><br>

    <label>Description:</label><br>
    <textarea name="description" required></textarea><br><br>

    <label>Dimensions:</label><br>
    <input type="text" name="dimensions"><br><br>

    <label>Color:</label><br>
    <input type="text" name="color"><br><br>

    <label>Category:</label><br>
    <select name="category" required>
      <option value="Jewelry">Jewelry</option>
      <option value="Guides">Guides</option>
      <option value="Homeschool Kits">Homeschool Kits</option>
      <option value="Legacy Art">Legacy Art</option>
      <option value="Other">Other</option>
    </select><br><br>

    <label>Upload Image:</label><br>
    <input type="file" name="image" accept="image/*" required><br><br>

    <label>Featured Item:</label>
    <input type="checkbox" name="featured"> Mark as Featured<br><br>

    <hr>
    <h2>Product Attributes (Sizes, Colors, etc.)</h2>
    <p style="color: #666; font-size: 14px;">Add different variations of your product like sizes (1 gallon, 2 gallon, etc.), colors, or any other attributes. Each variation can have its own price adjustment, SKU, and stock level.</p>
    
    <div id="attributes-container">
      <!-- Attributes will be added here dynamically -->
    </div>

    <button type="button" class="add-btn" onclick="addAttribute()">+ Add Attribute Type</button>

    <br><br>
    <button type="submit">Upload Product</button>
  </form>

  <script>
    let attributeCount = 0;

    function addAttribute() {
      const container = document.getElementById('attributes-container');
      const attrDiv = document.createElement('div');
      attrDiv.className = 'attribute-section';
      attrDiv.id = `attribute-${attributeCount}`;
      
      attrDiv.innerHTML = `
        <div class="attribute-header">
          <div style="flex: 1;">
            <label>Attribute Type:</label>
            <select name="attribute_type[${attributeCount}]" onchange="updateQuickButtons(${attributeCount}, this.value)" style="width: 200px;">
              <option value="">Select Type</option>
              <option value="Size">Size</option>
              <option value="Color">Color</option>
              <option value="Material">Material</option>
              <option value="Style">Style</option>
              <option value="Custom">Custom</option>
            </select>
          </div>
          <button type="button" class="remove-btn" onclick="removeAttribute(${attributeCount})">Remove Attribute</button>
        </div>
        
        <div id="quick-buttons-${attributeCount}" class="quick-size-buttons" style="display: none;">
          <strong>Quick Add:</strong>
          <button type="button" class="quick-size-btn" onclick="addQuickValue(${attributeCount}, '1 Gallon', 0)">1 Gallon</button>
          <button type="button" class="quick-size-btn" onclick="addQuickValue(${attributeCount}, '2 Gallon', 5)">2 Gallon</button>
          <button type="button" class="quick-size-btn" onclick="addQuickValue(${attributeCount}, '3 Gallon', 10)">3 Gallon</button>
          <button type="button" class="quick-size-btn" onclick="addQuickValue(${attributeCount}, '5 Gallon', 15)">5 Gallon</button>
          <button type="button" class="quick-size-btn" onclick="addQuickValue(${attributeCount}, '7 Gallon', 20)">7 Gallon</button>
        </div>
        
        <div class="attribute-values" id="values-${attributeCount}">
          <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 10px; margin-bottom: 5px; font-weight: bold;">
            <div>Value Name</div>
            <div>Price +/-</div>
            <div>SKU (optional)</div>
            <div>Stock (optional)</div>
          </div>
        </div>
        
        <button type="button" class="add-btn" onclick="addValue(${attributeCount})">+ Add Value</button>
      `;
      
      container.appendChild(attrDiv);
      attributeCount++;
    }

    function updateQuickButtons(attrIndex, type) {
      const quickButtons = document.getElementById(`quick-buttons-${attrIndex}`);
      if (type === 'Size') {
        quickButtons.style.display = 'block';
      } else {
        quickButtons.style.display = 'none';
      }
    }

    function addQuickValue(attrIndex, valueName, priceModifier) {
      const valuesContainer = document.getElementById(`values-${attrIndex}`);
      const valueIndex = valuesContainer.children.length - 1; // -1 for header row
      
      const valueRow = document.createElement('div');
      valueRow.className = 'value-row';
      valueRow.innerHTML = `
        <input type="text" name="attribute_values[${attrIndex}][]" value="${valueName}" placeholder="e.g., 1 Gallon" required>
        <input type="number" step="0.01" name="price_modifier[${attrIndex}][${valueIndex}]" value="${priceModifier}" placeholder="0.00">
        <input type="text" name="sku[${attrIndex}][${valueIndex}]" placeholder="SKU-001">
        <input type="number" name="stock[${attrIndex}][${valueIndex}]" placeholder="Stock">
      `;
      
      valuesContainer.appendChild(valueRow);
    }

    function addValue(attrIndex) {
      const valuesContainer = document.getElementById(`values-${attrIndex}`);
      const valueIndex = valuesContainer.children.length - 1; // -1 for header row
      
      const valueRow = document.createElement('div');
      valueRow.className = 'value-row';
      valueRow.innerHTML = `
        <input type="text" name="attribute_values[${attrIndex}][]" placeholder="e.g., 1 Gallon, Red, Small" required>
        <input type="number" step="0.01" name="price_modifier[${attrIndex}][${valueIndex}]" placeholder="0.00" title="Price adjustment (+ or -)">
        <input type="text" name="sku[${attrIndex}][${valueIndex}]" placeholder="SKU-001">
        <input type="number" name="stock[${attrIndex}][${valueIndex}]" placeholder="Stock">
      `;
      
      valuesContainer.appendChild(valueRow);
    }

    function removeAttribute(attrIndex) {
      const attrDiv = document.getElementById(`attribute-${attrIndex}`);
      attrDiv.remove();
    }

    // Add one attribute by default
    window.onload = function() {
      addAttribute();
    };
  </script>
</body>
</html>