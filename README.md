# Ilyas Branded Cycle Store

A professional e-commerce web application for selling bicycles online. Built with PHP, MySQL, and Bootstrap 5.

## 📋 Table of Contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Project Structure](#project-structure)
- [Configuration](#configuration)
- [Database Setup](#database-setup)
- [Usage](#usage)
- [File Descriptions](#file-descriptions)
- [Support](#support)

## ✨ Features

- **Product Management**: Browse, filter, and search through multiple bicycle categories
- **Shopping Cart**: Add/remove products from cart with persistent storage
- **User Authentication**: User registration and login system
- **Admin Dashboard**: Manage products and orders
- **Checkout System**: Secure order processing and payment handling
- **Responsive Design**: Mobile-friendly interface using Bootstrap 5
- **Dynamic Categories**: Shop by product categories
- **Product Details**: Comprehensive product information with images
- **Order Management**: Track and manage customer orders
- **Contact Form**: Customer communication channel

## 🔧 Requirements

- **PHP**: 7.4 or higher
- **MySQL**: 5.7 or higher
- **Web Server**: Apache (via XAMPP)
- **Browser**: Modern browser with JavaScript enabled

## 📥 Installation

### Step 1: Clone/Extract Project
Extract the project to your XAMPP htdocs directory:
```
c:\xampp\htdocs\Big-folder\ilyasbrandedcycle\first\
```

### Step 2: Start XAMPP
1. Open XAMPP Control Panel
2. Click "Start" for Apache
3. Click "Start" for MySQL

### Step 3: Create Database
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create a new database named `ilyasbrandedcyclestore`
3. Import the database schema (if provided) or run the SQL setup

### Step 4: Access Application
Navigate to: `http://localhost/ilyasbrandedcycle/first/`

## 📁 Project Structure

```
ilyasbrandedcycle/first/
├── index.php                 # Homepage
├── config.php                # Database configuration & helper functions
├── header.php                # Navigation header template
├── footer.php                # Footer template
├── products.php              # Products listing page
├── product-details.php       # Individual product details
├── cart.php                  # Shopping cart page
├── add-to-cart.php          # Cart functionality handler
├── checkout.php              # Checkout form page
├── process_checkout.php      # Order processing
├── checkout_success.php      # Order confirmation page
├── order-success.php         # Order summary page
├── login.php                 # User login page
├── register.php              # User registration page
├── contact.php               # Contact form page
├── about.php                 # About us page
├── insert-data.php           # Database sample data insertion
├── add-sample-data.php       # Additional sample data
└── README.md                 # This file
```

## ⚙️ Configuration

### Database Connection (config.php)
```php
define('DB_HOST', 'localhost');      // Database host
define('DB_USER', 'root');           // Database username
define('DB_PASS', '');               // Database password (default empty for XAMPP)
define('DB_NAME', 'ilyasbrandedcyclestore');  // Database name
define('SITE_URL', 'http://localhost/ilyasbrandedcycle');
define('SITE_NAME', 'Ilyas Branded Cycle Store');
```

**To change configuration:**
1. Edit `config.php`
2. Update database credentials if different from XAMPP defaults
3. Save and refresh the application

## 🗄️ Database Setup

### Required Tables

1. **users** - Store user account information
2. **products** - Bicycle product listings
3. **categories** - Product categories
4. **orders** - Customer orders
5. **order_items** - Individual items in orders
6. **cart** - Shopping cart items (optional, session-based by default)

### Initialize Sample Data
Run the sample data insertion scripts:
```
http://localhost/ilyasbrandedcycle/first/add-sample-data.php
http://localhost/ilyasbrandedcycle/first/insert-data.php
```

## 💻 Usage

### For Customers

1. **Browse Products**
   - Visit homepage to see featured products
   - Click "Shop Now" or navigate to Products
   - Filter by category

2. **View Product Details**
   - Click on any product to see full details
   - Check specifications, price, and availability
   - Read customer reviews (if available)

3. **Shopping Cart**
   - Add products to cart
   - Review cart items
   - Adjust quantities

4. **Checkout**
   - Enter shipping information
   - Select payment method
   - Complete order

5. **Account Management**
   - Register for new account
   - Login to view order history
   - Update profile information

### For Administrators

1. Access admin area (requires admin login)
2. Manage products and categories
3. Process orders
4. View sales analytics

## 📄 File Descriptions

| File | Purpose |
|------|---------|
| `index.php` | Homepage with featured products and categories |
| `config.php` | Database connection and utility functions |
| `products.php` | Product listing with filtering and search |
| `product-details.php` | Detailed product information |
| `cart.php` | Shopping cart display and management |
| `checkout.php` | Checkout form and order summary |
| `login.php` | User authentication |
| `register.php` | New user registration |
| `contact.php` | Customer contact form |
| `about.php` | Company information page |

## 🔐 Security Features

- Session-based authentication
- Input sanitization with `sanitize()` function
- SQL injection prevention with prepared statements
- Password hashing for user accounts
- HTTPS recommended for production

## 🐛 Troubleshooting

### Database Connection Error
- Ensure MySQL is running in XAMPP
- Check database credentials in `config.php`
- Verify database name exists

### Products Not Displaying
- Run sample data insertion scripts
- Check database has products with `status='active'`
- Verify categories exist in database

### Cart Not Working
- Clear browser cookies/cache
- Check PHP session configuration
- Verify JavaScript is enabled

### Page Not Found (404)
- Ensure files are in correct directory
- Check URL path matches directory structure
- Verify Apache is serving from correct root

## 📞 Support

For issues or questions:
1. Check this README first
2. Review error messages in browser console
3. Check Apache/MySQL logs in XAMPP
4. Verify all files are uploaded correctly

## 📝 License

This project is proprietary to Ilyas Branded Cycle Store.

---

**Last Updated**: November 2025  
**Version**: 1.0  
**Developer**: Ilyas Branded Cycle Store Team
