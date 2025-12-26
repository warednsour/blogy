# Blog Application

A simple blog application built with pure PHP 8.1+, Smarty templating engine, and MySQL.

## Features

- Blog posts with categories (many-to-many relationship)
- Homepage showing categories with latest 3 articles each
- Category pages with sorting and pagination
- Article detail pages with similar articles
- Database seeding functionality
- Clean URL routing
- Responsive design with SCSS

## Requirements

- PHP 8.1+
- MySQL 8.0+
- Apache with mod_rewrite
- Composer

## Installation

### Using Docker (Recommended)

1. Clone the repository
2. Run Docker Compose:
   ```bash
   docker-compose up -d
   ```

3. Install dependencies:
   ```bash
   docker-compose exec web composer install
   ```

4. Wait for MySQL to be ready (about 10-20 seconds). The database schema will be automatically imported from `sql/init.sql` on first container start.

   Note: If you need to manually import, use:
   ```bash
   docker-compose exec -T db mysql -u blog_user -pblog_password blog_db < sql/init.sql
   ```

5. Access the application at `http://localhost:8080`

6. Seed the database by visiting `http://localhost:8080/seed`

### Manual Installation

1. Clone the repository
2. Install dependencies:
   ```bash
   composer install
   ```

3. Configure database settings in `config/database.php` or set environment variables:
   - `DB_HOST`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`

4. Import database schema:
   ```bash
   mysql -u your_user -p your_database < sql/schema.sql
   ```

5. Configure your web server to point to the `public` directory

6. Ensure `.htaccess` is enabled in Apache

7. Seed the database by visiting `/seed`

## Project Structure

```
/
├── bootstrap.php      # Application bootstrap (autoloader, config)
├── composer.json      # Composer dependencies
├── docker-compose.yml # Docker Compose configuration
├── config/            # Configuration files
│   ├── config.php     # General configuration
│   ├── database.php   # Database configuration
│   └── routes.php     # Route definitions
├── src/               # Source code
│   ├── Core/          # Core classes
│   │   ├── Database.php  # Database connection (PDO)
│   │   └── Router.php    # Router class
│   ├── Controllers/   # Controllers
│   │   ├── BaseController.php
│   │   ├── HomeController.php
│   │   ├── CategoryController.php
│   │   ├── ArticleController.php
│   │   └── SeedController.php
│   ├── Models/        # Models
│   │   ├── Category.php
│   │   └── Article.php
│   └── Utils/         # Utilities
│       └── Similarity.php
├── templates/         # Smarty templates
│   ├── layouts/
│   │   └── main.tpl   # Main layout
│   ├── index.tpl      # Homepage
│   ├── category.tpl   # Category page
│   ├── article.tpl    # Article page
│   └── seed.tpl       # Seeding page
├── public/            # Public directory (web root)
│   ├── .htaccess      # Apache rewrite rules
│   ├── index.php      # Entry point
│   └── assets/        # Static assets
│       ├── css/
│       │   └── style.css  # Compiled CSS
│       ├── scss/
│       │   └── style.scss # SCSS source
│       └── images/     # Article images
├── sql/               # Database schema
│   ├── schema.sql     # Full schema (with CREATE DATABASE)
│   └── init.sql       # Init script for Docker
└── docker/            # Docker configuration
    └── Dockerfile     # PHP Apache Dockerfile
```

## Routes

- `GET /` - Homepage
- `GET /category/:id` - Category page with articles
- `GET /article/:id` - Article detail page
- `GET /seed` - Seeding page
- `POST /seed` - Execute seeding

## SCSS Compilation

The project includes SCSS files. To compile them to CSS:

```bash
sass public/assets/scss/style.scss public/assets/css/style.css
```

Or if you have the compiled CSS file, you can use it directly.

## License

This is a test project for interview purposes.

