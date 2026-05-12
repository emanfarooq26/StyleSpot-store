# 👕 StyleSpot - E-commerce Fashion Store

A complete e-commerce fashion store built with Laravel 10, Bootstrap 5, and MySQL. Features a clean white-based theme with modern shades of Blue, Green, Pink, and Purple. Includes full admin panel, shopping cart, order management, and contact system.

## ✨ Features

### Frontend Features
- 🏠 **Home Page** - Hero banner with gradient, categories section, featured products
- 📦 **Products Page** - Grid layout with search functionality and category filtering
- 🔍 **Single Product View** - Product details, image gallery, size/color selection
- 🛒 **Shopping Cart** - Session-based cart, update quantities, remove items
- 💳 **Checkout** - Order placement with Cash on Delivery
- 📧 **Contact Page** - Contact form with database storage and success alerts
- 📱 **Fully Responsive** - Mobile-friendly design with Bootstrap 5

### Admin Panel Features
- 📊 **Dashboard** - Statistics overview with cards (total products, orders, messages, pending orders)
- 🎯 **Product Management** - Complete CRUD operations with multiple image upload
  - Fields: brand_name, name, category, sizes (checkbox), color, description, price, multiple images
- 📋 **Order Management** - View all orders, view order details with items, update order status
- 👥 **User Management** - List all users who placed orders, view user details, delete users
- 👑 **Admin Management** - Create new admin accounts, delete existing admins
- 💬 **Contact Messages** - View messages from contact form, mark as read, delete messages

### DataTables Integration
- Yajra DataTables integrated in:
  - Products table
  - Orders table
  - Users table
  - Contact messages table

## 🚀 Technologies Used

- **Backend Framework:** Laravel 10
- **PHP Version:** PHP 8.1 or higher
- **Frontend:** Bootstrap 5, Blade Templating, HTML5, CSS3, JavaScript
- **JavaScript Libraries:** jQuery, DataTables, Font Awesome 6
- **Database:** MySQL
- **Authentication:** Laravel Breeze/Sanctum (Custom admin guard)
- **Image Storage:** Laravel Storage with public symlink

## 📋 Requirements

- PHP >= 8.1
- Composer
- MySQL >= 5.7
- Node.js (optional, for frontend assets)
- Web server (Apache/Nginx) or PHP artisan server

## 🔧 Complete Installation Guide

### Step 1: Clone the Repository

```bash
git clone https://github.com/yourusername/fashionstore.git
cd fashionstore
```

### Step 2: Install PHP Dependencies

### Step 3: Environment Configuration

Edit the `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fashionstore
DB_USERNAME=root
DB_PASSWORD=yourpassword

# Other configurations
APP_NAME=FashionStore
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

### Step 4: Generate Application Key

```bash
php artisan key:generate
```

### Step 5: Create Database

Open MySQL and create the database:

```bash
mysql -u root -p
```

```sql
CREATE DATABASE fashionstore;
EXIT;
```

### Step 6: Run Migrations

```bash
php artisan migrate
```

This will create all required tables:
- `users` - Customer information
- `admins` - Admin user accounts
- `products` - Product catalog
- `orders` - Customer orders
- `order_items` - Individual items in orders
- `contact_messages` - Contact form submissions
- `carts` - Shopping cart data (optional)

### Step 7: Create Storage Link (Important for Images)

```bash
php artisan storage:link
```

This creates a symbolic link from `public/storage` to `storage/app/public`.

### Step 8: Seed Database with Test Data

### Step 9: Clear Application Cache

```bash
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan config:clear
php artisan optimize:clear
```

### Step 10: Start Development Server

```bash
php artisan serve
```

## 🌐 Access URLs

| Page | URL |
|------|-----|
| Homepage | http://localhost:8000 |
| Products Page | http://localhost:8000/products |
| Cart Page | http://localhost:8000/cart |
| Checkout Page | http://localhost:8000/checkout |
| Contact Page | http://localhost:8000/contact |
| Admin Login | http://localhost:8000/admin/login |
| Admin Dashboard | http://localhost:8000/admin/dashboard |

### Default Login Credentials

**Admin Login:**
- Email: `admin@admin.com`
- Password: `password`

## 📁 Complete Project Structure

```
fashionstore/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminController.php          # Single admin controller with all functions
│   │   │   ├── CartController.php           # Shopping cart operations
│   │   │   ├── CheckoutController.php       # Order placement
│   │   │   ├── ContactController.php        # Contact form handling
│   │   │   ├── FrontendController.php       # Home page
│   │   │   └── ProductController.php        # Product listing and details
│   │   └── Middleware/
│   └── Models/
│       ├── Admin.php                        # Admin model (extends Authenticatable)
│       ├── ContactMessage.php               # Contact messages model
│       ├── Order.php                        # Orders model
│       ├── OrderItem.php                    # Order items model
│       ├── Product.php                      # Products model
│       └── User.php                         # Users model
├── bootstrap/
├── config/
│   └── auth.php                             # Admin guard configuration
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_users_table.php
│   │   ├── 2024_01_01_000002_create_admins_table.php
│   │   ├── 2024_01_01_000003_create_products_table.php
│   │   ├── 2024_01_01_000004_create_orders_table.php
│   │   ├── 2024_01_01_000005_create_order_items_table.php
│   │   ├── 2024_01_01_000006_create_contact_messages_table.php
│   │   └── 2024_01_01_000007_create_carts_table.php
│   └── seeders/
├── public/
│   └── storage/                             # Symlink to storage/app/public
├── resources/
│   └── views/
│       ├── admin/
│       │   ├── layouts/
│       │   │   └── app.blade.php            # Admin layout
│       │   ├── admins/
│       │   │   └── index.blade.php          # Manage admins
│       │   ├── dashboard.blade.php          # Admin dashboard
│       │   ├── login.blade.php              # Admin login page
│       │   ├── messages/
│       │   │   ├── index.blade.php          # Messages list
│       │   │   └── show.blade.php           # Message details
│       │   ├── orders/
│       │   │   ├── index.blade.php          # Orders list
│       │   │   └── show.blade.php           # Order details
│       │   ├── products/
│       │   │   ├── index.blade.php          # Products list
│       │   │   ├── create.blade.php         # Add product form
│       │   │   └── edit.blade.php           # Edit product form
│       │   └── users/
│       │       ├── index.blade.php          # Users list
│       │       └── show.blade.php           # User details
│       ├── cart/
│       │   └── index.blade.php              # Shopping cart page
│       ├── checkout/
│       │   └── index.blade.php              # Checkout page
│       ├── layouts/
│       │   └── app.blade.php                # Main frontend layout
│       ├── products/
│       │   ├── index.blade.php              # Products listing
│       │   └── show.blade.php               # Single product page
│       ├── contact.blade.php                # Contact page
│       └── home.blade.php                   # Home page
├── routes/
│   └── web.php                              # All application routes
├── storage/
│   └── app/public/products/                 # Uploaded product images
├── .env                                     # Environment configuration
├── composer.json
└── README.md
```

## 🛠️ Admin Panel Functionality

### Dashboard (`/admin/dashboard`)
- Statistics cards showing total products, orders, users, messages
- Pending orders count
- Recent orders table with status badges
- Recent messages list

### Products Management (`/admin/products`)
- **List View:** DataTable with search, sort, pagination
- **Add Product:** Form with fields - brand_name, name, category, sizes (checkboxes), color, description, price, multiple image upload
- **Edit Product:** Update all fields, replace images
- **Delete Product:** Remove product and associated images

### Orders Management (`/admin/orders`)
- **List View:** All orders with customer details
- **Order Details:** Customer info, order items, status update dropdown
- **Status Update:** Pending → Processing → Shipped → Delivered → Cancelled

### Users Management (`/admin/users`)
- **List View:** All registered users with order counts
- **User Details:** Profile info and order history
- **Delete User:** Remove user and associated orders

### Admins Management (`/admin/admins`)
- **List View:** All admin accounts
- **Create Admin:** Add new admin with email and password
- **Delete Admin:** Remove admin (cannot delete own account)

### Messages Management (`/admin/messages`)
- **List View:** All contact messages with read/unread status
- **Message Details:** Full message content
- **Reply:** Email button to reply directly
- **Delete:** Remove messages

## 🔄 Shopping Cart Workflow

1. **Add to Cart**
   - User selects size, color, quantity
   - Product added to session-based cart
   - Cart count updates in navbar

2. **Cart Page**
   - Display all cart items
   - Update quantities with +/- buttons
   - Remove individual items
   - Calculate subtotal and total

3. **Checkout Process**
   - Collect customer details (name, email, phone, address)
   - Optional account creation
   - Review order summary
   - Place order with Cash on Delivery

4. **Order Creation**
   - Generate unique order number (ORD-XXXXXXXX)
   - Create order record
   - Create order items with product snapshots
   - Clear session cart
   - Redirect with success message

## 📸 Image Upload System

- Products support multiple image uploads
- Images stored in `storage/app/public/products/`
- First image serves as featured image
- Admin can upload new images during edit (replaces all)
- Supported formats: JPEG, PNG, JPG, GIF (max 2MB each)


### 404 Errors on Routes
```bash
# Clear route cache
php artisan route:clear
php artisan route:cache

# Restart server
php artisan serve
```

### Database Connection Issues
```bash
# Check .env database settings
# Run migrations fresh
php artisan migrate:fresh
```
## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).



**Built with 💙 by FashionStore Team | Laravel 10 E-commerce Solution**
```

