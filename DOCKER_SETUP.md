# Docker Setup Instructions

## Prerequisites

- Docker installed on your system
- Docker Compose installed

## Step-by-Step Setup

### 1. Build and Start Containers

```bash
docker-compose up -d
```

This will:
- Build the PHP 8.1 + Apache container
- Start MySQL 8.0 container
- Create the necessary volumes
- Map ports 80 (web) and 3306 (MySQL)

### 2. Install PHP Dependencies

```bash
docker-compose exec web composer install
```

This installs Smarty and other dependencies defined in `composer.json`.

### 3. Wait for MySQL to Initialize

Wait about 10-20 seconds for MySQL to fully initialize before proceeding.

### 4. Import Database Schema

**Option A (Recommended):**
```bash
docker-compose exec -T db mysql -u blog_user -pblog_password blog_db < sql/schema.sql
```

**Option B (Alternative):**
```bash
docker cp sql/schema.sql blog_db:/schema.sql
docker-compose exec db sh -c "mysql -u blog_user -pblog_password blog_db < /schema.sql"
```

This creates the database tables: `categories`, `articles`, and `article_categories`.

### 5. Seed the Database

Visit in your browser:
```
http://localhost/seed
```

Click "Run Seeding" to populate the database with sample categories and articles.

### 6. Access the Application

Open your browser and navigate to:
```
http://localhost
```

## Useful Docker Commands

### View Logs
```bash
# All services
docker-compose logs -f

# Web server only
docker-compose logs -f web

# Database only
docker-compose logs -f db
```

### Stop Containers
```bash
docker-compose stop
```

### Start Containers (after stopping)
```bash
docker-compose start
```

### Stop and Remove Containers (keeps volumes)
```bash
docker-compose down
```

### Stop and Remove Everything (including volumes - **WARNING: deletes database data**)
```bash
docker-compose down -v
```

### Rebuild Containers (after Dockerfile changes)
```bash
docker-compose up -d --build
```

### Access Container Shell
```bash
# PHP/Apache container
docker-compose exec web bash

# MySQL container
docker-compose exec db bash
```

### Access MySQL CLI
```bash
docker-compose exec db mysql -u blog_user -pblog_password blog_db
```

## Troubleshooting

### Port 80 Already in Use

If port 80 is already in use, edit `docker-compose.yml` and change:
```yaml
ports:
  - "8080:80"  # Use port 8080 instead
```
Then access via `http://localhost:8080`

### Database Connection Issues

1. Make sure MySQL container is fully started (check logs: `docker-compose logs db`)
2. Verify environment variables in `docker-compose.yml` match `config/database.php`
3. Try restarting containers: `docker-compose restart`

### Permission Issues

If you encounter permission issues:
```bash
docker-compose exec web chown -R www-data:www-data /var/www/html
docker-compose exec web chmod -R 755 /var/www/html
```

### Clear Cache

If Smarty templates aren't updating:
```bash
docker-compose exec web rm -rf /var/www/html/templates_c/*
docker-compose exec web rm -rf /var/www/html/cache/*
```

## Database Credentials

Default credentials (defined in `docker-compose.yml`):
- **Host**: `db` (container name)
- **Database**: `blog_db`
- **Username**: `blog_user`
- **Password**: `blog_password`
- **Root Password**: `root_password`

These are already configured in the application's `config/database.php`.

