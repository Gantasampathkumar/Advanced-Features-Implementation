# PHP CRUD Blog

A complete PHP Blog Management System with Create, Read, Update, and Delete functionality using PHP, MySQL, HTML, CSS, JavaScript, and Bootstrap 5.

## Features

- Search blog posts by title, content, or author
- Paginated post listing with page navigation
- Dashboard analytics for total posts, authors, latest post date, and today's posts
- Responsive Bootstrap 5 UI with modern cards and mobile layout
- Delete confirmation modal with tooltips and loading animation
- Session-based authentication and prepared statements for security
- Improved empty state feedback and dismissible alerts
- Reusable header and footer components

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
4. Update `config/database.php` if your database name is different.
5. Open the project in your browser:

   http://localhost/php-crud-blog

## Search

- Use the search bar on the dashboard to find posts by title, content, or author.
- Search supports partial matches and is case-insensitive.
- Matching posts display dynamically, and if no results are found, a Bootstrap warning alert is shown.
- The clear button resets the search and loads all posts again.

## Pagination

- The posts table displays 5 posts per page.
- Pagination links include first/previous/next/last navigation.
- Search queries persist when moving between pages.
- Invalid page numbers are handled by redirecting the display to the nearest valid page.

## Dashboard Overview

The dashboard includes:

- **Total Posts**: Total number of posts in the blog.
- **Total Authors**: Unique author count.
- **Latest Post Date**: Date of the most recent post.
- **Posts Added Today**: Count of posts created today.

## Screenshots

Add your project screenshots here after running the application.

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
- Log in using your existing user account.
- Use the dashboard search field to filter posts.
- Navigate pages using the pagination controls at the bottom of the listing.
- Click **Add New Post** to create content.
- Use the edit and delete actions to manage posts.

## Verification

- Confirm search works by entering a partial title, author, or content keyword.
- Verify pagination displays only 5 posts per page and that page links update the result set.
- Test that search terms remain when clicking pagination controls.
- Ensure the delete confirmation modal appears before removal.
- Confirm alerts auto-hide after a few seconds.
