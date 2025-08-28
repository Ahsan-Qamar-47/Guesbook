# Guestbook Web Application

A modern, secure guestbook web application built with PHP and MySQL. Users can register, log in, post messages with moods, like and rate messages, and view community stats. Responsive design and CSRF protection included.

## Screenshots

![Guestbook Main Page](images/Dashboard.png)


![User Login](images/Login.png)


![User Registration](images/Register.png)

## Features

- User registration and login (with password hashing)
- Post messages with name, location, mood, and message
- Like and rate messages (1-5 stars)
- View stats: total messages, total likes, average rating
- Responsive, modern UI (custom CSS)
- CSRF protection for all forms
- MySQL database with normalized schema

## Technologies Used

- PHP (backend logic)
- MySQL (database)
- HTML/CSS (frontend, responsive design)
- JavaScript (mood selection UI)
- No frameworks required

## Setup Instructions

1. **Clone or Download the Project**

2. **Database Setup**
   - Import [`Database.sql`](Database.sql) into your MySQL server to create the required tables.

3. **Configure Database Connection**
   - Edit [`includes/db.php`](includes/db.php) if your MySQL credentials differ.

4. **Run Locally**
   - Place the project in your web server's root (e.g., `htdocs` for XAMPP).
   - Access via `http://localhost/your-folder/index.php`.

5. **Register and Start Using**
   - Register a new user and start posting messages!

## File Structure

- `index.php` - Main guestbook page
- `login.php`, `register.php`, `logout.php` - Authentication
- `submit.php`, `like.php`, `rate.php` - Message actions
- `includes/` - Database and utility functions
- `css/style.css` - Stylesheet
- `images/` - UI images/screenshots

## Security

- Passwords are hashed using PHP's `password_hash`
- All forms protected with CSRF tokens
- User input is sanitized and validated

## License

This project is for educational/demo purposes. Feel free to modify and