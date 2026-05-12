# Pottery E-commerce Website - Setup Instructions

## 📋 Prerequisites

- **Web Server**: Apache/Nginx with PHP support
- **PHP Version**: 7.4 or higher
- **MySQL**: 5.7 or higher / MariaDB 10.2+
- **Extensions**: PDO, PDO_MySQL, GD, mbstring, OpenSSL

## 🚀 Installation Steps

### Step 1: Database Setup

1. Create a new MySQL database:
```sql
CREATE DATABASE pottery_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Import the database schema:
```bash
mysql -u root -p pottery_shop < database_schema.sql
```

Or execute the SQL file through phpMyAdmin.

### Step 2: File Structure

Create the following directory structure:

```
pottery_shop/
│
├── index.php                  # Homepage
├── products.php               # Product catalog
├── product.php                # Single product page
├── cart.php                   # Shopping cart
├── checkout.php               # Checkout page
├── login.php                  # User login
├── register.php               # User registration
├── profile.php                # User profile
├── orders.php                 # Order history
├── about.php                  # About us page
├── contact.php                # Contact page
├── search.php                 # Search results
├── logout.php                 # Logout handler
├── config.php                 # Configuration file
│
├── includes/
│   ├── header.php            # Site header
│   └── footer.php            # Site footer
│
├── ajax/
│   ├── add_to_cart.php       # Add to cart handler
│   ├── update_cart.php       # Update cart handler
│   ├── remove_from_cart.php  # Remove from cart
│   └── get_cart_count.php    # Get cart count
│
├── admin/
│   ├── dashboard.php         # Admin dashboard
│   ├── products.php          # Manage products
│   ├── orders.php            # Manage orders
│   ├── users.php             # Manage users
│   ├── categories.php        # Manage categories
│   ├── reviews.php           # Manage reviews
│   ├── banners.php           # Manage banners
│   └── settings.php          # Site settings
│
├── assets/
│   ├── css/
│   │   └── style.css         # Main stylesheet
│   ├── js/
│   │   └── main.js           # Main JavaScript
│   └── images/
│       ├── logo.png
│       ├── placeholder.jpg
│       └── pottery-making.jpg
│
└── uploads/
    ├── products/             # Product images
    ├── banners/              # Banner images
    └── categories/           # Category images
```

### Step 3: Configuration

1. Open `config.php` and update the database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'pottery_shop');
```

2. Update the site URL:

```php
define('SITE_URL', 'http://yourdomain.com');
```

3. Configure payment gateways:
   - **eSewa**: Get merchant ID from https://esewa.com.np/
   - **Khalti**: Get public key from https://khalti.com/

4. Set up email (optional):
   - Configure SMTP settings in `config.php`
   - Use for order confirmations and notifications

### Step 4: File Permissions

Set appropriate permissions for upload directories:

```bash
chmod 755 uploads/
chmod 755 uploads/products/
chmod 755 uploads/banners/
chmod 755 uploads/categories/
```

### Step 5: Default Admin Account

**Email**: admin@potteryshop.com  
**Password**: admin123

⚠️ **IMPORTANT**: Change the admin password immediately after first login!

## 📦 Complete File List

### Core PHP Files

**index.php** - Homepage with featured products and banners  
**products.php** - Product catalog with filters and sorting  
**product.php** - Single product detail page  
**cart.php** - Shopping cart  
**checkout.php** - Checkout process  
**login.php** - User authentication  
**register.php** - User registration  
**profile.php** - User profile management  
**orders.php** - Order history and tracking  
**about.php** - About us page  
**contact.php** - Contact form  
**search.php** - Search functionality  

### AJAX Handlers (ajax/)

```php
// ajax/add_to_cart.php
<?php
require_once '../config.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$product_id = intval($data['product_id']);
$quantity = intval($data['quantity'] ?? 1);

$db = Database::getInstance()->getConnection();

// Check if product exists and has stock
$stmt = $db->prepare("SELECT stock_quantity FROM products WHERE product_id = ? AND is_active = 1");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
    exit;
}

if ($product['stock_quantity'] < $quantity) {
    echo json_encode(['success' => false, 'message' => 'Insufficient stock']);
    exit;
}

// Add or update cart
$stmt = $db->prepare("INSERT INTO cart (user_id, product_id, quantity) 
                      VALUES (?, ?, ?) 
                      ON DUPLICATE KEY UPDATE quantity = quantity + ?");
$stmt->execute([$_SESSION['user_id'], $product_id, $quantity, $quantity]);

echo json_encode(['success' => true, 'message' => 'Added to cart']);
?>
```

```php
// ajax/get_cart_count.php
<?php
require_once '../config.php';
header('Content-Type: application/json');

echo json_encode(['count' => getCartCount()]);
?>
```

### Admin Panel Files

All admin files should include authentication check:

```php
<?php
require_once '../config.php';
requireAdmin();
// Admin panel content...
?>
```

**admin/dashboard.php** - Overview with statistics  
**admin/products.php** - Product management (CRUD)  
**admin/orders.php** - Order management  
**admin/users.php** - User management  
**admin/categories.php** - Category management  
**admin/reviews.php** - Review moderation  
**admin/banners.php** - Banner management  

## 🎨 Styling Guide

### Color Scheme (Clay/Pottery Theme)
- Primary: `#A0522D` (Sienna - Clay)
- Secondary: `#D2691E` (Chocolate - Terracotta)
- Accent: `#CD853F` (Peru - Light Clay)
- Dark: `#3E2723` (Dark Brown)
- Light: `#F5E6D3` (Cream)
- Background: `#FFF8F0` (Warm White)

### Typography
- Font Family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif
- Headers: Bold, warm colors
- Body: 1rem / 1.6 line height

## 🔐 Security Best Practices

1. **Password Hashing**: Use `password_hash()` and `password_verify()`
2. **SQL Injection**: Use prepared statements with PDO
3. **XSS Protection**: Use `htmlspecialchars()` for output
4. **CSRF Protection**: Implement token validation for forms
5. **File Uploads**: Validate file types and sizes
6. **Session Security**: Set secure session parameters

```php
// In config.php
session_set_cookie_params([
    'lifetime' => 3600,
    'path' => '/',
    'domain' => '',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Strict'
]);
```

## 💳 Payment Integration

### eSewa Integration

```php
// checkout.php - eSewa payment
<form action="https://esewa.com.np/epay/main" method="POST">
    <input type="hidden" name="amt" value="<?php echo $amount; ?>">
    <input type="hidden" name="psc" value="0">
    <input type="hidden" name="pdc" value="0">
    <input type="hidden" name="txAmt" value="0">
    <input type="hidden" name="tAmt" value="<?php echo $amount; ?>">
    <input type="hidden" name="pid" value="<?php echo $order_number; ?>">
    <input type="hidden" name="scd" value="<?php echo ESEWA_MERCHANT_ID; ?>">
    <input type="hidden" name="su" value="<?php echo ESEWA_SUCCESS_URL; ?>">
    <input type="hidden" name="fu" value="<?php echo ESEWA_FAILURE_URL; ?>">
    <button type="submit">Pay with eSewa</button>
</form>
```

### Khalti Integration

```javascript
// Add Khalti checkout script
<script src="https://khalti.s3.ap-south-1.amazonaws.com/KPG/dist/2020.12.17.0.0.0/khalti-checkout.iffe.js"></script>

var config = {
    "publicKey": "<?php echo KHALTI_PUBLIC_KEY; ?>",
    "productIdentity": "<?php echo $order_number; ?>",
    "productName": "Pottery Order",
    "productUrl": "<?php echo SITE_URL; ?>",
    "eventHandler": {
        onSuccess(payload) {
            // Verify payment and update order
            window.location.href = 'payment_success.php?txn=' + payload.token;
        },
        onError(error) {
            console.log(error);
        }
    }
};

var checkout = new KhaltiCheckout(config);
```

## 📱 Responsive Design

The design is mobile-first and responsive with breakpoints:
- Mobile: < 480px
- Tablet: 481px - 768px
- Desktop: > 768px

## 🔧 Additional Features to Implement

1. **Email Notifications**
   - Order confirmation
   - Order status updates
   - Password reset

2. **Advanced Search**
   - Autocomplete
   - Recent searches
   - Popular searches

3. **Wishlist**
   - Save products for later
   - Share wishlist

4. **Product Comparison**
   - Compare multiple products
   - Side-by-side view

5. **Inventory Management**
   - Low stock alerts
   - Automated reordering

6. **Analytics**
   - Sales reports
   - Customer insights
   - Product performance

## 🐛 Troubleshooting

### Common Issues

**Database Connection Failed**
- Check database credentials in config.php
- Verify MySQL service is running
- Check user permissions

**Images Not Displaying**
- Verify upload directory permissions (755)
- Check file paths in config.php
- Ensure GD extension is enabled

**Session Issues**
- Check session.save_path in php.ini
- Verify session directory is writable
- Check for session conflicts

**Payment Gateway Errors**
- Verify merchant IDs and keys
- Check callback URLs
- Test in sandbox mode first

## 📞 Support

For issues or questions:
- Email: support@potteryhaven.com
- Documentation: Check inline code comments
- Database: Refer to schema comments

## 🔄 Updates & Maintenance

### Regular Tasks
1. Backup database weekly
2. Update product inventory
3. Monitor order status
4. Review and approve customer reviews
5. Check error logs

### Version Control
Keep track of changes using Git:

```bash
git init
git add .
git commit -m "Initial pottery shop setup"
```

## 📄 License

This software is provided as-is for the pottery shop business.

---

**Last Updated**: October 2025  
**Version**: 1.0.0