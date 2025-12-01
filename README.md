# Ninja Coding Store - E-Commerce Platform

An advanced e-commerce platform with a powerful product attribute system for managing product variations.

## 🌟 Features

### Product Attribute System
- **Multiple Attribute Types**: Size, Color, Material, Style, and Custom attributes
- **Quick-Add Buttons**: Pre-configured buttons for common gallon sizes (1, 2, 3, 5, 7 gallons)
- **Price Modifiers**: Each variation can adjust the base price up or down
- **SKU Tracking**: Unique identifiers for each product variation
- **Stock Management**: Track inventory levels independently for each variation
- **Multiple Attributes**: Combine different attribute types on the same product

### Product Management
- Easy-to-use upload interface
- Image upload and management
- Category organization
- Featured product marking
- Automatic slug generation

## 📋 Recent Updates

### Latest Enhancement: Product Attribute System
The upload-product.php file has been enhanced with a comprehensive attribute system that allows you to:
- Create products with multiple size options (1 gallon, 2 gallon, 3 gallon, 7 gallon, etc.)
- Set different prices for each variation
- Track SKUs and stock levels independently
- Use quick-add buttons for instant gallon size entry
- Add multiple attribute types (Size, Color, Material, Style, Custom)

## 🚀 Quick Start

### Installation
1. Clone this repository
2. Upload to your web server
3. Ensure PHP 7.4+ is installed
4. Create `products/` and `products/images/` directories
5. Set proper permissions (755 for folders, 644 for files)

### Usage
1. Navigate to `upload-product.php` to add products
2. Fill in basic product information
3. Click "Add Attribute Type" to add variations
4. Select "Size" to see quick-add buttons for gallon sizes
5. Customize prices, SKUs, and stock levels
6. Submit to save your product

## 📖 Documentation

- **QUICK_START.md** - 5-minute quick start guide
- **IMPLEMENTATION_SUMMARY.md** - Complete feature overview
- **PRODUCT_ATTRIBUTES_GUIDE.md** - Detailed technical documentation
- **GITHUB_SETUP_GUIDE.md** - GitHub integration guide
- **attribute-system-demo.html** - Visual demonstration
- **product-display-example.php** - Frontend implementation example

## 💡 Example Use Case

### Plant Pot with Multiple Sizes
```
Product: Ceramic Plant Pot
Base Price: $15.00

Sizes Available:
├─ 1 Gallon: $15.00 (SKU: POT-1GAL, Stock: 50)
├─ 2 Gallon: $20.00 (SKU: POT-2GAL, Stock: 30)
├─ 3 Gallon: $25.00 (SKU: POT-3GAL, Stock: 20)
└─ 7 Gallon: $35.00 (SKU: POT-7GAL, Stock: 10)
```

## 🛠️ Technical Details

### Data Structure
Products are saved in JSON format with the following structure:
```json
{
  "name": "Product Name",
  "price": "15.00",
  "attributes": [
    {
      "type": "Size",
      "values": [
        {
          "name": "1 Gallon",
          "price_modifier": 0,
          "sku": "PROD-1GAL",
          "stock": 50
        }
      ]
    }
  ]
}
```

### Key Files
- `upload-product.php` - Enhanced product upload form
- `products/products.json` - Product data storage
- `product-display-example.php` - Frontend display example

## 🎯 Categories Supported
- Jewelry
- Guides
- Homeschool Kits
- Legacy Art
- Other

## 📦 Requirements
- PHP 7.4 or higher
- Web server (Apache/Nginx)
- Write permissions for products directory

## 🤝 Contributing
This is a private project. For questions or suggestions, please contact the repository owner.

## 📄 License
All rights reserved.

## 🔗 Links
- Repository: https://github.com/ebonyrvgypsyclan/bjw0111

## 📞 Support
For questions about the product attribute system, refer to the documentation files included in this repository.

---

**Last Updated:** January 2025
**Version:** 2.0 (with Product Attribute System)