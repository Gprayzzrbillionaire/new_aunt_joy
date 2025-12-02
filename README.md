# Aunt Joy Restaurant Management System

A complete restaurant management system with online ordering, role-based access control, and order tracking for Aunt Joy Restaurant in Mzuzu.

## Features

- **Online Ordering** - Customers can browse menu and place orders
- **Role-Based Access** - Admin, Manager, Sales, and Customer roles
- **Order Management** - Track orders from pending to delivered
- **Menu Management** - Add, edit, and manage meals and categories
- **User Management** - Admin can manage users and assign roles
- **Reports & Analytics** - Sales reports and system statistics

## Tech Stack

- **Backend**: PHP 8+
- **Database**: MySQL
- **Frontend**: HTML, CSS, JavaScript
- **Server**: Apache (XAMPP)

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/Gprayzzrbillionaire/new_aunt_joy.git
   cd new_aunt_joy
   ```

2. **Setup XAMPP**
   - Install XAMPP and start Apache + MySQL
   - Place project in `C:\xampp\htdocs\new_aunt_joy`

3. **Create Database**
   - Visit `http://localhost/new_aunt_joy/database/setup_database.php`
   - Or import `database/database.sql` via phpMyAdmin

4. **Access the System**
   - Visit `http://localhost/new_aunt_joy`
   - Register first user (becomes admin automatically)

## Project Structure

```
new_aunt_joy/
├── config/          # Database configuration
├── includes/        # Shared PHP files (auth, helpers, etc.)
├── admin/           # Admin panel files
├── manager/         # Manager dashboard
├── sales/           # Sales management
├── database/        # Database setup files
├── assets/          # CSS, JS, images
└── *.php           # Main public pages
```

## Default Roles

- **Customer** - Browse menu, place orders
- **Sales** - Manage order status
- **Manager** - View reports, export data
- **Admin** - Full system access

## License

MIT License