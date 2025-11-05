# EzStock - Inventory Management System

A comprehensive web-based inventory management system designed for small businesses to efficiently track warehouse stock, manage sales, and generate invoices.

![EzStock Logo](./images/Logo1.png)

## 📋 Project Overview

EzStock is a full-featured inventory management solution originally built for a small printing business but adaptable for any small business requiring warehouse stock tracking. The system provides complete CRUD (Create, Read, Update, Delete) functionality for all data types, along with advanced sales and expense data visualization capabilities.

This project was developed as part of my Final Year Project (FYP) for the Diploma in Information Technology program. It demonstrates practical application of web development concepts including database integration, backend logic in PHP, and frontend design using HTML, CSS, and JavaScript.

## ✨ Key Features

- **Product Management** - Add, edit, delete, and track product inventory
- **Category Management** - Organize products into customizable categories
- **Order Processing** - Create and manage customer orders with ease
- **Sales Tracking** - Monitor sales performance with detailed records
- **Invoice Generation** - Generate professional invoices for orders
- **Supplier Management** - Maintain supplier information and relationships
- **Client Management** - Keep track of customer data and purchase history
- **User Management** - Admin-controlled user account management
- **Sales Analytics** - Visual data representation of sales and expenses
- **Dashboard** - Real-time overview of business metrics and recent activities
- **Role-Based Access** - Separate permissions for Admin and User roles

## 🛠️ Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP 8.2.0
- **Database**: MySQL
- **Charting Library**: Chart.js
- **Icons**: Material Symbols Outlined

## 📦 Prerequisites

Before you begin, ensure you have the following installed:

- [XAMPP v3.3.0](https://www.apachefriends.org/download.html) or higher
- A modern web browser (Chrome, Firefox, Edge, or Safari)

## 🚀 Installation & Setup

### Step 1: Install XAMPP

1. Download and install XAMPP v3.3.0 from the official website
2. Ensure PHP 8.2.0 is included in your XAMPP installation

### Step 2: Clone/Download the Project

1. Clone this repository or download the project files
2. Copy the `ezstock-app` folder to your XAMPP `htdocs` directory
   ```
   C:\xampp\htdocs\ezstock-app
   ```

### Step 3: Database Setup

1. Start **Apache** and **MySQL** from the XAMPP Control Panel
2. Open your web browser and navigate to: `http://localhost/phpmyadmin`
3. Create a new database named `ezstock` (or your preferred name)
4. Import the database:
   - Click on the newly created database
   - Go to the **Import** tab
   - Click **Choose File** and select `ezstock-app.sql` from the project folder
   - Click **Go** to import the database schema and initial data

### Step 4: Configure Database Connection (Optional)

If you need to modify database credentials:

1. Navigate to `classes/dbconn.classes.php`
2. Update the database connection parameters if necessary:
   ```php
   private $host = "localhost";
   private $user = "root";
   private $pwd = "";
   private $dbName = "ezstock";
   ```

### Step 5: Launch the Application

1. Ensure Apache and MySQL are running in XAMPP
2. Open your web browser and navigate to:
   ```
   http://localhost/ezstock-app
   ```
3. You will be redirected to the login page

## 🔐 Default Login Credentials

### Administrator Account

- **Username**: `JpeX`
- **Password**: `1515`

### User Roles

The system supports two user roles:

1. **Admin** - Full access to all features including user management
2. **User** - Standard access to inventory and sales features (no user management)

> **Note**: It's highly recommended to change the default admin password after first login for security purposes.

## 📂 Project Structure

```
ezstock-app/
├── classes/              # PHP classes for business logic
│   ├── dbconn.classes.php
│   ├── login.classes.php
│   ├── productupdater.classes.php
│   └── ...
├── edit/                 # Edit pages for all entities
│   ├── edit_product.php
│   ├── edit_category.php
│   └── ...
├── includes/             # PHP include files
│   ├── login.inc.php
│   ├── productupdate.inc.php
│   └── ...
├── images/               # Image assets
├── imagelogin/           # Login page images
├── index.php             # Dashboard (main page)
├── product.php           # Product management
├── category.php          # Category management
├── order.php             # Order management
├── sales.php             # Sales tracking
├── supplier.php          # Supplier management
├── clients.php           # Client management
├── users.php             # User management (admin only)
├── login.php             # Login page
├── style.css             # Main stylesheet
├── index.js              # Main JavaScript file
├── chart_creation.js     # Chart.js integration
├── fetch_totals.js       # Sales data fetching
└── ezstock-app.sql       # Database schema and data
```

## 💡 Usage Guide

### Dashboard

- View real-time sales metrics
- Monitor total sales, expenses, and profit
- Check recent sales transactions
- See top performing clients
- Interactive sales vs expenses chart

### Product Management

- Add new products with details (name, category, price, quantity)
- Update existing product information
- Delete products from inventory
- Track stock levels

### Order Management

- Create new customer orders
- Edit existing orders
- Generate and print order invoices
- Track order history

### Sales Tracking

- Record sales transactions
- Link sales to specific clients and products
- View sales history and analytics
- Print sales reports

### Reports & Analytics

- Visual representation of sales data
- Expense tracking
- Profit calculations
- Client purchase analytics

## 🔧 Troubleshooting

### Common Issues

**Cannot connect to database**

- Ensure MySQL is running in XAMPP Control Panel
- Verify database credentials in `classes/dbconn.classes.php`
- Check if the database `ezstock` exists in phpMyAdmin

**Page not found (404)**

- Verify the project is in the correct htdocs directory
- Check that Apache is running
- Ensure the URL is correct: `http://localhost/ezstock-app`

**Login not working**

- Verify database was imported correctly
- Check if users table contains the admin account
- Clear browser cache and cookies

**Charts not displaying**

- Ensure Chart.js is loaded (check browser console for errors)
- Verify sales data exists in the database
- Check JavaScript console for any errors

