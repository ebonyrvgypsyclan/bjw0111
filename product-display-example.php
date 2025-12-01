<?php
// product-display-example.php
// This is an example of how to display products with attributes on your product page

// Load products from JSON
$products_file = 'products/products.json';
$products = file_exists($products_file) ? json_decode(file_get_contents($products_file), true) : [];

// Get product by slug (example)
$product_slug = $_GET['id'] ?? '';
$product = null;

foreach ($products as $p) {
    if ($p['slug'] === $product_slug) {
        $product = $p;
        break;
    }
}

if (!$product) {
    echo "Product not found";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> | Legacy Store</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .product-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .product-image {
            width: 100%;
            border-radius: 8px;
        }
        .product-info h1 {
            margin-top: 0;
            color: #333;
        }
        .price-display {
            font-size: 32px;
            color: #4CAF50;
            font-weight: bold;
            margin: 20px 0;
        }
        .base-price {
            text-decoration: line-through;
            color: #999;
            font-size: 24px;
            margin-right: 10px;
        }
        .attribute-section {
            margin: 20px 0;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 5px;
        }
        .attribute-section h3 {
            margin-top: 0;
            color: #555;
        }
        .attribute-options {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }
        .attribute-option {
            padding: 10px 20px;
            border: 2px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            background: white;
        }
        .attribute-option:hover {
            border-color: #4CAF50;
            background: #f1f8f4;
        }
        .attribute-option.selected {
            border-color: #4CAF50;
            background: #4CAF50;
            color: white;
        }
        .attribute-option.out-of-stock {
            opacity: 0.5;
            cursor: not-allowed;
            text-decoration: line-through;
        }
        .stock-info {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }
        .stock-low {
            color: #ff9800;
        }
        .stock-out {
            color: #f44336;
        }
        .add-to-cart {
            background: #4CAF50;
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            margin-top: 20px;
            width: 100%;
        }
        .add-to-cart:hover {
            background: #45a049;
        }
        .add-to-cart:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .selected-options {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .selected-options h4 {
            margin-top: 0;
        }
        .price-breakdown {
            font-size: 14px;
            color: #666;
            margin-top: 10px;
        }
        @media (max-width: 768px) {
            .product-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="product-container">
        <div class="product-image-section">
            <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                 class="product-image">
        </div>
        
        <div class="product-info">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            
            <div class="price-display">
                <span id="current-price">$<?php echo number_format($product['price'], 2); ?></span>
            </div>
            
            <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            
            <?php if (!empty($product['attributes'])): ?>
                <div id="attributes-container">
                    <?php foreach ($product['attributes'] as $attrIndex => $attribute): ?>
                        <div class="attribute-section">
                            <h3>Select <?php echo htmlspecialchars($attribute['type']); ?>:</h3>
                            <div class="attribute-options" data-attribute-index="<?php echo $attrIndex; ?>">
                                <?php foreach ($attribute['values'] as $valueIndex => $value): ?>
                                    <?php 
                                    $isOutOfStock = isset($value['stock']) && $value['stock'] !== null && $value['stock'] <= 0;
                                    $isLowStock = isset($value['stock']) && $value['stock'] !== null && $value['stock'] > 0 && $value['stock'] <= 5;
                                    ?>
                                    <div class="attribute-option <?php echo $isOutOfStock ? 'out-of-stock' : ''; ?>"
                                         data-attribute-type="<?php echo htmlspecialchars($attribute['type']); ?>"
                                         data-value="<?php echo htmlspecialchars($value['name']); ?>"
                                         data-price-modifier="<?php echo $value['price_modifier']; ?>"
                                         data-sku="<?php echo htmlspecialchars($value['sku'] ?? ''); ?>"
                                         data-stock="<?php echo $value['stock'] ?? ''; ?>"
                                         onclick="selectAttribute(this, <?php echo $attrIndex; ?>)">
                                        <div><?php echo htmlspecialchars($value['name']); ?></div>
                                        <?php if ($value['price_modifier'] != 0): ?>
                                            <div style="font-size: 12px; color: #666;">
                                                <?php echo $value['price_modifier'] > 0 ? '+' : ''; ?>
                                                $<?php echo number_format($value['price_modifier'], 2); ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (isset($value['stock']) && $value['stock'] !== null): ?>
                                            <div class="stock-info <?php echo $isLowStock ? 'stock-low' : ($isOutOfStock ? 'stock-out' : ''); ?>">
                                                <?php 
                                                if ($isOutOfStock) {
                                                    echo "Out of Stock";
                                                } elseif ($isLowStock) {
                                                    echo "Only " . $value['stock'] . " left!";
                                                } else {
                                                    echo $value['stock'] . " in stock";
                                                }
                                                ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="selected-options" id="selected-options" style="display: none;">
                    <h4>Your Selection:</h4>
                    <div id="selection-summary"></div>
                    <div class="price-breakdown" id="price-breakdown"></div>
                </div>
            <?php endif; ?>
            
            <button class="add-to-cart" id="add-to-cart-btn" onclick="addToCart()">
                Add to Cart
            </button>
        </div>
    </div>

    <script>
        const basePrice = <?php echo $product['price']; ?>;
        const productData = <?php echo json_encode($product); ?>;
        let selectedAttributes = {};
        
        function selectAttribute(element, attrIndex) {
            // Check if out of stock
            if (element.classList.contains('out-of-stock')) {
                alert('This option is currently out of stock.');
                return;
            }
            
            // Remove selection from siblings
            const siblings = element.parentElement.querySelectorAll('.attribute-option');
            siblings.forEach(sib => sib.classList.remove('selected'));
            
            // Add selection to clicked element
            element.classList.add('selected');
            
            // Store selection
            const attrType = element.dataset.attributeType;
            selectedAttributes[attrType] = {
                value: element.dataset.value,
                priceModifier: parseFloat(element.dataset.priceModifier),
                sku: element.dataset.sku,
                stock: element.dataset.stock
            };
            
            updatePrice();
            updateSelectionSummary();
        }
        
        function updatePrice() {
            let totalModifier = 0;
            
            // Sum all price modifiers
            for (let attr in selectedAttributes) {
                totalModifier += selectedAttributes[attr].priceModifier;
            }
            
            const finalPrice = basePrice + totalModifier;
            document.getElementById('current-price').textContent = '$' + finalPrice.toFixed(2);
            
            // Update price breakdown
            if (Object.keys(selectedAttributes).length > 0) {
                let breakdown = `Base Price: $${basePrice.toFixed(2)}`;
                for (let attr in selectedAttributes) {
                    const modifier = selectedAttributes[attr].priceModifier;
                    if (modifier !== 0) {
                        breakdown += `<br>${attr}: ${modifier > 0 ? '+' : ''}$${modifier.toFixed(2)}`;
                    }
                }
                breakdown += `<br><strong>Total: $${finalPrice.toFixed(2)}</strong>`;
                document.getElementById('price-breakdown').innerHTML = breakdown;
            }
        }
        
        function updateSelectionSummary() {
            const summaryDiv = document.getElementById('selection-summary');
            const selectedOptionsDiv = document.getElementById('selected-options');
            
            if (Object.keys(selectedAttributes).length === 0) {
                selectedOptionsDiv.style.display = 'none';
                return;
            }
            
            selectedOptionsDiv.style.display = 'block';
            
            let summary = '';
            for (let attr in selectedAttributes) {
                summary += `<strong>${attr}:</strong> ${selectedAttributes[attr].value}<br>`;
                if (selectedAttributes[attr].sku) {
                    summary += `<small>SKU: ${selectedAttributes[attr].sku}</small><br>`;
                }
            }
            
            summaryDiv.innerHTML = summary;
        }
        
        function addToCart() {
            // Check if all attributes are selected
            const totalAttributes = <?php echo count($product['attributes'] ?? []); ?>;
            const selectedCount = Object.keys(selectedAttributes).length;
            
            if (totalAttributes > 0 && selectedCount < totalAttributes) {
                alert('Please select all options before adding to cart.');
                return;
            }
            
            // Calculate final price
            let totalModifier = 0;
            for (let attr in selectedAttributes) {
                totalModifier += selectedAttributes[attr].priceModifier;
            }
            const finalPrice = basePrice + totalModifier;
            
            // Prepare cart item
            const cartItem = {
                product: productData.name,
                slug: productData.slug,
                basePrice: basePrice,
                finalPrice: finalPrice,
                attributes: selectedAttributes,
                image: productData.image,
                quantity: 1
            };
            
            // Here you would typically send this to your cart system
            console.log('Adding to cart:', cartItem);
            
            // For demo purposes, show alert
            let message = `Added to cart:\n${productData.name}\n`;
            for (let attr in selectedAttributes) {
                message += `${attr}: ${selectedAttributes[attr].value}\n`;
            }
            message += `Price: $${finalPrice.toFixed(2)}`;
            
            alert(message);
            
            // You could also save to localStorage or send to server
            // saveToCart(cartItem);
        }
        
        // Optional: Save to localStorage
        function saveToCart(item) {
            let cart = JSON.parse(localStorage.getItem('cart') || '[]');
            cart.push(item);
            localStorage.setItem('cart', JSON.stringify(cart));
        }
    </script>
</body>
</html>