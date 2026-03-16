# PHP Auth (Sessions + MySQL)

This is a minimal user registration and session-based login flow using PHP and MySQL.

## Setup

1. Create a MySQL database and user.
2. Run the schema in `schema.sql`.
3. Update database credentials in `config.php`.
4. Serve the project with a PHP-enabled web server (Apache, Nginx + PHP-FPM, or `php -S`).

## Routes

- `register.php` Create a new account
- `login.php` Login with email and password
- `dashboard.php` Protected page for logged-in users
- `logout.php` End session
