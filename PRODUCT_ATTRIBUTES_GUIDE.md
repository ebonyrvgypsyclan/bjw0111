# Product Attributes System - User Guide

## Overview
The enhanced upload-product.php now supports flexible product attributes like sizes, colors, materials, and custom variations. This allows you to create products with multiple options (e.g., 1 gallon, 2 gallon, 3 gallon, 7 gallon sizes).

## Key Features

### 1. **Multiple Attribute Types**
You can add different types of attributes to your products:
- **Size** - For products with different sizes (gallons, dimensions, etc.)
- **Color** - For color variations
- **Material** - For different materials
- **Style** - For style variations
- **Custom** - For any other attribute type

### 2. **Quick Add Buttons for Sizes**
When you select "Size" as the attribute type, quick-add buttons appear for common gallon sizes:
- 1 Gallon (base price)
- 2 Gallon (+$5)
- 3 Gallon (+$10)
- 5 Gallon (+$15)
- 7 Gallon (+$20)

You can customize these price modifiers or add values manually.

### 3. **Price Modifiers**
Each attribute value can have a price adjustment:
- **Positive values** (+5.00) increase the base price
- **Negative values** (-2.50) decrease the base price
- **Zero** (0.00) keeps the base price

### 4. **SKU Tracking**
Assign unique SKU codes to each variation for inventory management:
- Example: PLANT-1GAL, PLANT-2GAL, PLANT-3GAL

### 5. **Stock Management**
Track inventory levels for each variation independently.

## How to Use

### Step 1: Fill Basic Product Information
1. Enter product name, base price, description
2. Add dimensions, color, category
3. Upload product image
4. Mark as featured if desired

### Step 2: Add Attributes
1. Click **"+ Add Attribute Type"** button
2. Select the attribute type from dropdown (e.g., "Size")
3. If you selected "Size", quick-add buttons will appear

### Step 3: Add Attribute Values
**Option A: Use Quick Add (for sizes)**
- Click the quick-add buttons (1 Gallon, 2 Gallon, etc.)
- Pre-filled values will be added with suggested price modifiers

**Option B: Manual Entry**
- Click **"+ Add Value"** button
- Enter the value name (e.g., "1 Gallon")
- Enter price modifier (e.g., 0 for base price, 5 for +$5)
- Optionally add SKU and stock quantity

### Step 4: Add Multiple Attributes (Optional)
You can add multiple attribute types to the same product:
- Example: Size (1 Gallon, 2 Gallon) AND Color (Red, Blue)
- Each combination creates a unique product variation

### Step 5: Submit
Click **"Upload Product"** to save your product with all attributes.

## Example Use Cases

### Example 1: Plant Pots with Different Sizes
**Product:** Ceramic Plant Pot
**Base Price:** $15.00

**Attribute: Size**
- 1 Gallon: +$0.00 (Final: $15.00)
- 2 Gallon: +$5.00 (Final: $20.00)
- 3 Gallon: +$8.00 (Final: $23.00)
- 7 Gallon: +$20.00 (Final: $35.00)

### Example 2: T-Shirt with Size and Color
**Product:** Cotton T-Shirt
**Base Price:** $20.00

**Attribute 1: Size**
- Small: +$0.00
- Medium: +$0.00
- Large: +$2.00
- XL: +$4.00

**Attribute 2: Color**
- White: +$0.00
- Black: +$0.00
- Red: +$1.00

### Example 3: Jewelry with Material Options
**Product:** Custom Bracelet
**Base Price:** $50.00

**Attribute: Material**
- Silver: +$0.00 (Final: $50.00)
- Gold Plated: +$25.00 (Final: $75.00)
- Solid Gold: +$200.00 (Final: $250.00)

## JSON Output Structure

The product data is saved with this structure:

```json
{
  "name": "Ceramic Plant Pot",
  "price": "15.00",
  "description": "Beautiful ceramic pot for your plants",
  "category": "Other",
  "attributes": [
    {
      "type": "Size",
      "values": [
        {
          "name": "1 Gallon",
          "price_modifier": 0,
          "sku": "POT-1GAL",
          "stock": 50
        },
        {
          "name": "2 Gallon",
          "price_modifier": 5,
          "sku": "POT-2GAL",
          "stock": 30
        },
        {
          "name": "3 Gallon",
          "price_modifier": 10,
          "sku": "POT-3GAL",
          "stock": 20
        },
        {
          "name": "7 Gallon",
          "price_modifier": 20,
          "sku": "POT-7GAL",
          "stock": 10
        }
      ]
    }
  ]
}
```

## Tips and Best Practices

1. **Consistent Naming**: Use consistent naming for attribute values (e.g., always "1 Gallon" not "1 gal" or "One Gallon")

2. **Price Strategy**: Set your base price as the lowest option, then add positive modifiers for larger/premium options

3. **SKU Format**: Use a consistent SKU format like: PRODUCTCODE-ATTRIBUTE (e.g., PLANT-1GAL, PLANT-2GAL)

4. **Stock Tracking**: Keep stock numbers updated to avoid overselling

5. **Multiple Attributes**: When using multiple attributes, the final price = base price + sum of all selected modifiers

6. **Remove Unwanted**: Use the "Remove Attribute" button to delete attribute types you don't need

## Troubleshooting

**Q: Quick add buttons don't appear**
A: Make sure you selected "Size" from the attribute type dropdown

**Q: How do I remove a value?**
A: Currently, you need to clear the value name field. Empty values won't be saved.

**Q: Can I edit attributes after uploading?**
A: You'll need to create an edit product page or manually edit the products.json file

**Q: What if I don't need attributes?**
A: Simply don't add any attributes. The product will work with just the base price.

## Next Steps

To display these attributes on your product pages, you'll need to:
1. Update your product display page to show attribute options
2. Add JavaScript to calculate final prices based on selected attributes
3. Create an "Add to Cart" system that handles attribute selections
4. Update your cart to show selected attributes with each item

Would you like help implementing the frontend display for these attributes?