# Restaurant Management System - Project Documentation

## 1. Project Overview
This project is a comprehensive Restaurant Management System built with **PHP** and **MySQL**. It features a modern, responsive public-facing website for customers to browse menus, place orders, and track their status, along with a robust Admin Panel for managing products, categories, users, and orders.

### Key Features
- **Public Side**:
  - **Dynamic Home Page**: Features hero section, exclusive deals, popular categories, and restaurant brands.
  - **Menu & Search**: Real-time search by keywords (e.g., "Burger") and category filtering (e.g., Vegan, Sushi).
  - **User Accounts**: Registration, Login, and Profile management.
  - **Cart & Checkout**: Full shopping cart experience with order placement.
  - **Track Order**: Users can view their past order history and current status.
  - **Special Offers**: Dedicated page for discounted items.

- **Admin Portal**:
  - **Dashboard**: Quick stats (though primarily product/user focused currently).
  - **Product Management**: Full CRUD (Create, Read, Update, Delete) for menu items, including image uploads and URL handling.
  - **User Management**: Manage users, assign roles (Admin/User), and reset passwords.
  - **Secure Access**: Protected by session-based authentication and role verification.

---

## 2. Technical Architecture

### 2.1 File Structure
The project is organized into a clean MVC-like structure (though using flat PHP for simplicity):

```
/Restaurant
├── admin/                  # Admin panel files
│   ├── index.php           # Admin dashboard
│   ├── products.php        # Product management (List/Add/Delete)
│   ├── edit_product.php    # Product editing logic
│   ├── users.php           # User management (List/Add/Delete)
│   ├── edit_user.php       # User editing logic
│   └── ...
├── assets/                 # CSS, Images, JS
├── config/                 # Configuration files
│   └── db.php              # Database connection
├── includes/               # Reusable components
│   ├── header.php          # Navbar and HTML head
│   ├── footer.php          # Footer section
│   └── functions.php       # Helper functions (Auth, Image handling)
├── index.php               # Home page
├── menu.php                # Menu and Search page
├── product.php             # Single product detail view
├── cart.php                # Shopping cart logic
├── checkout.php            # Checkout process
├── orders.php              # User order tracking
├── offers.php              # Special deals page
├── login.php               # User login
├── register.php            # User registration
└── init.sql                # Database schema
```

### 2.2 Database Schema (`init.sql`)
The system uses a relational MySQL database with the following key tables:

1.  **`users`**: Stores customer and admin accounts.
    *   `id`, `username`, `email`, `password` (hashed), `role` ('admin' or 'user').
2.  **`categories`**: Defines menu sections (e.g., Burgers, Drinks).
    *   `id`, `name`, `image`.
3.  **`products`**: The menu items.
    *   `id`, `category_id` (FK), `name`, `description`, `price`, `image`.
4.  **`orders`**: Order headers.
    *   `id`, `user_id` (FK), `total_price`, `status` ('pending', 'completed', etc.), `address`, `phone`.
5.  **`order_items`**: Line items for each order.
    *   `id`, `order_id` (FK), `product_id` (FK), `quantity`, `price`.

---

## 3. Detailed Code Explanation

### 3.1 Core Configuration
**`config/db.php`**:
Establishes the connection to the MySQL database.
```php
$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP password
$db   = 'restaurant_db';
$conn = new mysqli($host, $user, $pass, $db);
```

**`includes/functions.php`**:
Contains improved helper functions used across the site.
- `get_project_image_url($img)`: Smart image loader. Checks if `$img` is a valid URL (return as-is), if it's a local file existing in `assets/images` (return relative path), or falls back to a placeholder.
- `require_login()`: Enforces authentication. If not logged in, redirects to login page with a `?redirect=` parameter to return the user to their original destination.

### 3.2 Public Pages

**`index.php` (Home)**:
- **Hero Section**: Includes a search form pointing to `menu.php?q=...`.
- **Search & Filter**: Category buttons (Vegan, Sushi) are links to filtered menu results.
- **Dynamic Content**: Fetches popular categories from the DB and displays verified restaurant logos (WikiMedia/WorldVectorLogo).

**`menu.php` (Browser & Search)**:
- **Search Logic**:
  ```php
  $search = $_GET['q'];
  if ($search) {
      // LIKE query for name or description
      $sql = "SELECT * FROM products WHERE name LIKE ? ...";
  }
  ```
- **Category Filter**: Filter by `category_id`.
- **Display**: Grids of products with "Add to Cart" buttons.

**`cart.php` (Shopping Cart)**:
- Manages `$_SESSION['cart']` array.
- Handles Add, Remove, and Update Quantity actions.
- Calculates totals dynamically.

**`orders.php` (Track Order)**:
- **Secure**: Requires login.
- **Logic**: Queries `orders` table for the current `$_SESSION['user_id']`.
- **Display**: Table showing Order ID, Date, Status (colored badge), and Total.

### 3.3 Admin Portal

**`admin/products.php`**:
- **List**: Displays all products with images.
- **CRUD Operations**:
  - **Create**: Modal form to add products (supports Image URL or File Upload).
  - **Update**: Edit button links to `edit_product.php`.
  - **Delete**: Removes product from DB.

**`admin/users.php`**:
- **List**: Shows registered users and admins.
- **CRUD Operations**:
  - **Create**: "Add User" modal to create accounts with specific Roles (Admin/User).
  - **Update**: Link to `edit_user.php` to change roles or passwords.
  - **Delete**: Admin can delete users (but not themselves).

**Security in Admin**:
All admin pages include `require_admin()` (assumed/implied) check which verifies `$_SESSION['role'] === 'admin'`.

---

## 4. Setup Instructions
1.  **Server**: Install XAMPP or WAMP.
2.  **Files**: Place the `Restaurant` folder in `htdocs` (e.g., `C:\xampp\htdocs\Restaurant`).
3.  **Database**:
    - Open phpMyAdmin.
    - Create database `restaurant_db`.
    - Import `init.sql`.
4.  **Run**: Visit `http://localhost:8080/Restaurant`.
5.  **Admin Login**: `admin@example.com` / `password`.
