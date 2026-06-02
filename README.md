# PHP CRUD Blog

A complete PHP Blog Management System with Create, Read, Update, and Delete functionality using PHP, MySQL, HTML, CSS, JavaScript, and Bootstrap 5.

## Features

- Add new blog posts with title, content, and author
- Display all posts in a responsive Bootstrap table
- Edit existing posts with pre-filled form fields
- Delete posts with confirmation
- Prepared statements using MySQLi for SQL injection protection
- Reusable header and footer components
- Responsive layout for desktop and mobile
- User registration and login with password hashing
- Session-based access control for dashboard pages

## Folder Structure

php-crud-blog/
├── index.php
├── create.php
├── edit.php
├── delete.php
├── login.php
├── register.php
├── logout.php
├── config/
│   └── database.php
├── includes/
│   ├── auth.php
│   ├── header.php
│   └── footer.php
├── css/
│   └── style.css
├── js/
│   └── script.js
├── assets/
│   └── images/
├── schema.sql
└── README.md

## Installation

1. Copy the `php-crud-blog` folder into your XAMPP `htdocs` directory.
2. Start Apache and MySQL using the XAMPP control panel.
3. Ensure your MySQL database and the `posts` and `users` tables are already created in phpMyAdmin.
4. If needed, import `schema.sql` to create the required tables.
5. Update `config/database.php` if your database name is different.
6. Open the project in your browser:

   http://localhost/php-crud-blog

## Database Configuration

Edit `config/database.php` and set your database values:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "blog"; // Change to your existing database name
```

## How to Run

- Visit `http://localhost/php-crud-blog` in your browser.
- Use the **Add New Post** button to create a post.
- Use the **Edit** button to update a post.
- Use the **Delete** button to remove a post.

## Screenshots

Add your project screenshots here after running the application.

## Notes

- This project uses Core PHP without a framework.
- All database interactions use prepared statements for security.
- The `created_at` timestamp is automatically handled by MySQL at insert time.
- User passwords are securely stored using `password_hash()`.
