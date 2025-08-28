# E-Shopper E-Commerce Platform

A complete e-commerce solution built with PHP, MongoDB, and modern web technologies. This platform provides a full shopping experience with user authentication, product management, shopping cart, order processing, and admin dashboard.

## Features

### 🛍️ **Shopping Experience**
- **Home Page**: Featured products, categories, and hero section
- **Product Catalog**: Browse products with search and filtering
- **Product Details**: Detailed product information and images
- **Shopping Cart**: Add, remove, and update cart items
- **Checkout Process**: Complete purchase with shipping and payment
- **Order Management**: Track order status and history

### 👤 **User Management**
- **User Registration**: Create new accounts with validation
- **User Login**: Secure authentication system
- **User Dashboard**: Personal profile and order history
- **Password Security**: Encrypted password storage

### 🛒 **Cart & Orders**
- **Shopping Cart**: Persistent cart with quantity management
- **Order Processing**: Complete checkout workflow
- **Order Tracking**: View order status and details
- **Order History**: Access to all past orders

### 🔧 **Admin Features**
- **Admin Dashboard**: Overview of sales and orders
- **Product Management**: Add, edit, and delete products
- **Order Management**: Update order statuses
- **User Management**: View and manage user accounts
- **Sales Analytics**: Revenue and order statistics

### 🎨 **Design & UX**
- **Responsive Design**: Works on all devices
- **Modern UI**: Bootstrap 5 and Font Awesome icons
- **User-Friendly**: Intuitive navigation and interfaces
- **Professional Look**: Clean and attractive design

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MongoDB
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework**: Bootstrap 5
- **Icons**: Font Awesome 6
- **Server**: Apache/Nginx (XAMPP compatible)

## Requirements

- PHP 7.4 or higher
- MongoDB server
- Web server (Apache/Nginx)
- Composer (for dependencies)
- Modern web browser

## Installation

### 1. **Clone or Download**
Download the project files to your web server directory (e.g., `htdocs` for XAMPP).

### 2. **Install Dependencies**
```bash
composer install
```

### 3. **MongoDB Setup**
- Install MongoDB server
- Start MongoDB service
- Create a database named `ecommerce`

### 4. **Database Configuration**
Edit `config/database.php` if you need to change MongoDB connection settings:
```php
private $host = 'localhost';     // MongoDB host
private $port = '27017';         // MongoDB port
private $database = 'ecommerce'; // Database name
```

### 5. **Initialize Database**
Run the database initialization script to create sample data:
```bash
php setup/init_db.php
```

This will create:
- Admin user (admin@eshopper.com / admin123)
- Sample products in various categories

### 6. **Web Server Configuration**
- Ensure your web server can execute PHP files
- Make sure the `assets` folder is accessible
- Set proper permissions for file uploads if needed

## Usage

### **For Customers**
1. **Browse Products**: Visit the home page or shop page
2. **Create Account**: Register for a new account
3. **Add to Cart**: Click "Add to Cart" on any product
4. **Manage Cart**: View and modify cart items
5. **Checkout**: Complete purchase with shipping details
6. **Track Orders**: View order status in dashboard

### **For Administrators**
1. **Login**: Use admin credentials (admin@eshopper.com / admin123)
2. **Dashboard**: View sales statistics and recent activity
3. **Manage Products**: Add, edit, or remove products
4. **Process Orders**: Update order statuses
5. **Monitor Sales**: Track revenue and order metrics

## File Structure

```
e-shopper/
├── api/                    # API endpoints
│   └── cart.php          # Cart operations
├── assets/                # Static assets
│   ├── css/              # Stylesheets
│   └── images/           # Product images
├── config/                # Configuration files
│   └── database.php      # Database connection
├── includes/              # PHP classes and functions
│   ├── auth.php          # Authentication system
│   ├── cart.php          # Cart management
│   ├── orders.php        # Order management
│   └── products.php      # Product management
├── setup/                 # Setup and initialization
│   └── init_db.php       # Database initialization
├── index.php             # Home page
├── login.php             # User login
├── register.php          # User registration
├── shop.php              # Product catalog
├── cart.php              # Shopping cart
├── checkout.php          # Checkout process
├── dashboard.php         # User dashboard
├── admin.php             # Admin dashboard
├── logout.php            # User logout
└── README.md             # This file
```

## Database Collections

- **users**: User accounts and profiles
- **products**: Product catalog and inventory
- **orders**: Customer orders and status

## Security Features

- **Password Hashing**: Secure password storage using PHP's built-in functions
- **Session Management**: Secure user sessions
- **Input Validation**: Form validation and sanitization
- **SQL Injection Protection**: MongoDB driver protection
- **XSS Prevention**: Output escaping and validation

## Customization

### **Adding New Products**
1. Login as admin
2. Go to Admin Dashboard
3. Click "Add Product"
4. Fill in product details
5. Upload product image to `assets/images/`

### **Modifying Styles**
Edit CSS files in `assets/css/` to customize the appearance:
- `index.css` - Home page styles
- `shop.css` - Shop page styles
- `cart.css` - Cart page styles
- `checkout.css` - Checkout page styles

### **Adding New Features**
The modular structure makes it easy to add new features:
- Create new PHP classes in `includes/`
- Add new API endpoints in `api/`
- Create new pages following the existing pattern

## Troubleshooting

### **Common Issues**

1. **MongoDB Connection Error**
   - Ensure MongoDB service is running
   - Check connection settings in `config/database.php`
   - Verify MongoDB is accessible on the specified port

2. **Products Not Displaying**
   - Run `setup/init_db.php` to create sample data
   - Check MongoDB collections exist
   - Verify product images are in `assets/images/`

3. **Cart Not Working**
   - Ensure user is logged in
   - Check `api/cart.php` is accessible
   - Verify session management is working

4. **Admin Access Issues**
   - Use correct admin credentials
   - Check user role is set to 'admin' in database
   - Verify admin.php file permissions

### **Debug Mode**
Enable error reporting in PHP for debugging:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## Support

For issues or questions:
1. Check the troubleshooting section above
2. Verify all requirements are met
3. Check PHP error logs
4. Ensure MongoDB is running and accessible

## License

This project is provided as-is for educational and development purposes.

## Contributing

Feel free to:
- Report bugs or issues
- Suggest new features
- Submit improvements
- Share your customizations

---

**Happy Shopping! 🛍️**

Built with ❤️ using PHP and MongoDB
