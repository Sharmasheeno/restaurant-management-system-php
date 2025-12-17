# 🍔 Order.uk - Gourmet Restaurant System

**Order.uk** is a full-featured Restaurant Management System designed to provide a seamless food ordering experience for customers and a robust management tool for admins. Built with **PHP** and **MySQL**, it features a responsive design, real-time search, and comprehensive shopping cart functionality.

## 🚀 Key Features

### For Customers
- **😋 Browse & Search**: Easily find food by category (Vegan, Sushi, etc.) or keyword search.
- **🛒 Shopping Cart**: Full cart management with dynamic price calculation.
- **🔒 User Accounts**: Register, Login, and Manage Profile.
- **📦 Track Orders**: View past order history and current status in real-time.
- **🔥 Exclusive Deals**: Dedicated section for special offers and discounts.

### For Admins
- **🛠️ Product Management**: Full CRUD (Add, Edit, Delete) for menu items. Supports Image URLs.
- **👥 User Management**: Manage registered users, assign Admin/User roles, and reset passwords.
- **📊 Dashboard**: centralized control panel.

---

## 📸 Screenshots

### 1. Home Page
*The landing page featuring hero section, search, and exclusive deals.*
![Home Page](screenshots/home_desktop.png)

### 2. Menu & Search
*Browse all items or filter by category. Includes search functionality.*
![Menu Page](screenshots/menu_page.png)

### 3. Special Offers
*Dedicated page for limited-time discounts.*
![Special Offers](screenshots/special_offers.png)

### 4. Admin Dashboard - Products
*Manage your menu items with Full CRUD capabilities.*
![Admin Products](screenshots/admin_products.png)

### 5. Admin Dashboard - Users
*Control user access and manage roles.*
![Admin Users](screenshots/admin_users.png)

### 6. Track Order
*Customers can track their order history.*
![Track Order](screenshots/track_order_page.png)

---

## 🛠️ Tech Stack
- **Backend**: Native PHP (8.x)
- **Database**: MySQL / MariaDB
- **Frontend**: HTML5, Bootstrap 5, Custom CSS
- **Server**: Apache (XAMPP/WAMP)

---

## ⚙️ Installation Guide

1.  **Clone the Repository**
    ```bash
    git clone https://github.com/yourusername/restaurant-system.git
    ```
2.  **Setup Database**
    - Create a database named `restaurant_db`.
    - Import the `init.sql` file provided in the root directory.
3.  **Configure Connection**
    - Check `config/db.php` and update credentials if necessary (Default: root/empty).
4.  **Run**
    - Serve the project via Apache (htdocs) or PHP built-in server.
    - Visit `http://localhost/Restaurant`.

## 🔐 Credentials
- **Admin**: `admin@example.com` / `password`

---

## 📜 Documentation
For a deep dive into the code structure and logic, please refer to the [PROJECT_DOCUMENTATION.md](PROJECT_DOCUMENTATION.md) file.
