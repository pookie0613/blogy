# Simple Blog - PHP with Smarty

A simple blog application built with pure PHP, MySQL, and Smarty templating engine.

## Features

- Blog posts with categories (many-to-many relationship)
- Home page showing latest posts by category
- Category pages with sorting and pagination
- Post detail pages with related posts
- View count tracking
- Seeding functionality

## Technology Stack

- PHP 8.1+
- MySQL 8.0
- Smarty 4.3
- SCSS for styling
- Docker for containerization

## Project Structure

```
.
├── app/
│   ├── Controllers/        # MVC Controllers
│   ├── Services/           # Business logic
│   ├── Repositories/       # Data access layer
│   ├── Models/             # Data models
│   ├── Database/           # Database connection
│   └── Router/             # Routing system
├── config/                 # Configuration files
├── database/
│   ├── migrations/         # Database migrations
│   └── seeds/              # Database seeders
├── templates/              # Smarty templates
│   ├── layouts/
│   └── pages/
├── public/                 # Public assets and entry point
│   ├── assets/
│   │   └── css/
│   └── index.php
├── scss/                   # SCSS source files
└── storage/                # Storage for Smarty cache/compile

```

## Installation

### Quick Start

That's it! Just run:

```bash
docker-compose up
```

This single command will automatically:
- Start all Docker containers (PHP, MySQL, SCSS compiler)
- Wait for MySQL to be ready
- Install PHP dependencies (Composer)
- Install Node.js dependencies (for SCSS compilation)
- Run database migrations
- Seed the database with sample data
- Set proper file permissions
- Start the web server

**First-time setup:**
1. Create a `.env` file from `.env.example` (if it doesn't exist):
   ```bash
   cp .env.example .env
   ```
2. Run Docker Compose:
   ```bash
   docker-compose up
   ```

The application will be available at http://localhost:8080 once the containers are up.

### Environment Configuration

Before running `docker-compose up`, make sure you have a `.env` file with the following variables:

```env
DB_HOST=mysql
DB_DATABASE=blog_db
DB_USERNAME=blog_user
DB_PASSWORD=blog_password
MYSQL_ROOT_PASSWORD=root_password
PHP_PORT=8080
MYSQL_PORT=3306
```

You can copy `.env.example` to `.env` and modify as needed.

### Additional Commands

**Run in detached mode:**
```bash
docker-compose up -d
```

**View logs:**
```bash
docker-compose logs -f
```

**Stop containers:**
```bash
docker-compose down
```

**Rebuild containers:**
```bash
docker-compose up --build
```

**Compile SCSS manually (if needed):**
```bash
docker-compose exec scss npm run sass:build
```

**Watch SCSS for changes:**
```bash
docker-compose exec scss npm run sass:watch
```

**Run migrations manually (if needed):**
```bash
docker-compose exec php php database/migrate.php
```

**Run seeds manually (if needed):**
```bash
docker-compose exec php php database/seeds/Seeder.php
```

## Access

- Application: http://localhost:8080
- MySQL: localhost:3306
  - Database: blog_db
  - Username: blog_user
  - Password: blog_password

## Routes

- `/` - Home page (categories with latest posts)
- `/category/{id}` - Category page with posts (supports ?sort=created_at|view_count&order=ASC|DESC&page=1)
- `/post/{id}` - Single post page with related posts

## Development

### Automatic Setup

The entrypoint script automatically handles:
- ✅ Waiting for MySQL to be ready
- ✅ Installing Composer dependencies
- ✅ Running database migrations (idempotent - safe to run multiple times)
- ✅ Seeding the database (only if empty)
- ✅ Setting storage permissions

### SCSS Compilation

The SCSS watcher runs automatically in a separate container. Any changes to files in the `scss/` directory will automatically compile to `public/assets/css/`.

### Database

- Migrations run automatically on container startup
- Seeds only run if the database is empty (prevents duplicates)
- All migrations are idempotent and safe to run multiple times

## Notes

- Storage directories are automatically created and set with proper permissions
- Images in seed data use Unsplash URLs as placeholders
- The application follows a Laravel-like structure for organization
- The seeder checks if data exists before seeding to prevent duplicates

