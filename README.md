# TAU SEN305 Holiday Assignment – Blog Platform

**Matric Number:** 24/30COEC025

A full-stack multi-user blogging platform built with Laravel. It provides a web interface and a RESTful API secured with JWT authentication.

## Features

- User registration, login and logout.
- JWT-based API authentication.
- Create, view, edit and delete blog posts.
- Organize posts into categories.
- Comment on published posts.
- Search and filter posts.
- Pagination for blog posts.
- Ownership protection for posts and comments.
- Responsive interface using Bootstrap 5.

## Technologies Used

- PHP 8.3
- Laravel 13
- MySQL 8.4
- Bootstrap 5
- JWT Authentication (`php-open-source-saver/jwt-auth`)
- Postman
- Git and GitHub

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/Solomon-Tubosun/tau-sen305-holiday-24-30coec025.git
   ```

2. Enter the project directory:

   ```bash
   cd tau-sen305-holiday-24-30coec025
   ```

3. Install dependencies:

   ```bash
   composer install
   ```

4. Create your environment file:

   ```bash
   copy .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Configure your MySQL database in `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tau_sen305_blog
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. Create the database, then run:

   ```bash
   php artisan migrate --seed
   ```

8. Generate the JWT secret:

   ```bash
   php artisan jwt:secret
   ```

9. Start the development server:

   ```bash
   php artisan serve
   ```

10. Visit `http://127.0.0.1:8000`.

## API Documentation

API base URL:

`http://127.0.0.1:8000/api/v1`

The API supports registration, login, profile access, categories, posts, comments and JWT-protected operations.

The Postman collection is available at:

`docs/api_collection.json`

## Running Tests

Run the automated test suite:

```bash
php artisan test
```

## Author

**Matric Number:** 24/30COEC025

**Course:** TAU-SEN305