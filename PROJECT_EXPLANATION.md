# Gourmet Haven - Project Explanation

This document explains the technical details of the Restaurant Management System "bit-by-bit" to help you understand the code and present it for your final project.

## 1. Project Overview
This is a comprehensive web application built using **Pure PHP** (no frameworks), **MySQL** for the database, and **Bootstrap 5** for the responsive user interface. It features a complete customer ordering flow and an admin panel for management.

## 2. Setup Guide
Before running the project:
1.  **Database Import**: Open your database tool (e.g., phpMyAdmin), create a database named `restaurant_db`, and import the `init.sql` file provided in the root directory.
2.  **Configuration**: Open `config/db.php` and ensure the `$user` and `$pass` match your local MySQL credentials.

## 3. Folder Structure
- **`assets/`**: Contains CSS, JavaScript, and Images. `style.css` handles custom styling.
- **`config/`**: Contains `db.php` for database connection settings.
- **`includes/`**: Reusable code blocks.
    - `header.php`: Navigation bar and HTML head.
    - `footer.php`: Footer and JS scripts.
    - `functions.php`: Helper functions like `redirect()`, `escape()`, and session management.
- **`admin/`**: Contains all administration pages (protected area).
- **`root`**: The main public pages (`index.php`, `menu.php`, etc.).

## 4. Key Technical Concepts

### Database Connection (`config/db.php`)
We use the `mysqli` object-oriented interface to connect to MySQL.
```php
$conn = new mysqli($host, $user, $pass, $dbname);
```
If the connection fails, the script dies and shows an error. This `$conn` variable is included in almost every page.

### Authentication & Sessions
- **Sessions**: We start a session (`session_start()`) in `functions.php` which is included at the top of every page. This allows us to store user data (like `user_id` and `cart`) across different pages.
- **Password Security**: We use `password_hash()` when registering to secure passwords and `password_verify()` during login. WE NEVER store plain text passwords.
- **Role-Based Access**: The `users` table has a `role` column ('admin' or 'customer').
    - Only users with `role === 'admin'` can access the `admin/` folder (checked via `is_admin()` function).

### Shopping Cart Logic (`cart.php`)
The cart is stored in the PHP Session: `$_SESSION['cart']`.
- It is an associative array where the **Key** is the Product ID and the **Value** is the Quantity.
- **Adding**: We check if the ID exists in the array; if yes, we increase quantity; if no, we add it.
- **Displaying**: We run a SQL query `WHERE id IN (...)` to fetch details for only the products currently in the session.

### Checkout Flow (`checkout.php`)
1.  **Validation**: Checks if user is logged in (`require_login()`) and if cart is not empty.
2.  **Transaction**:
    - Creates a record in `orders` table.
    - Iterates through cart items and creates records in `order_items`.
    - Updates order total.
3.  **Cleanup**: `unset($_SESSION['cart'])` clears the shopping cart after a successful order.

## 5. Security Measures
- **SQL Injection Prevention**: We use **Prepared Statements** (`$stmt->prepare(...)` and `$stmt->bind_param(...)`) for all database queries involving user input.
- **XSS Protection**: Inputs are sanitized using `htmlspecialchars()` via our custom `escape()` function before being displayed.
- **Access Control**: Admin pages check for admin session at the very top of the file; if not found, they redirect to login.

## 6. Admin Portal
- **Dashboard**: Aggregates data (counts of users, orders, etc.) using SQL `COUNT()` queries.
- **Product Management**: Allows uploading images (saved to `assets/images/`) and saving paths to the database.
- **Order Management**: Admins can view order details and update the status (Pending -> Completed).

This project demonstrates a solid understanding of core PHP web development principles, database design, and security best practices.
