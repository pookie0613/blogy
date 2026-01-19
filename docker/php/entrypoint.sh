#!/bin/bash

echo "🚀 Starting PHP container initialization..."

# Wait for MySQL to be ready
echo "⏳ Waiting for MySQL to be ready..."
counter=0
until php -r "
try {
    \$pdo = new PDO(
        'mysql:host=${DB_HOST:-mysql};dbname=${DB_DATABASE}',
        '${DB_USERNAME}',
        '${DB_PASSWORD}'
    );
    \$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo 'MySQL is ready!\n';
    exit(0);
} catch (PDOException \$e) {
    exit(1);
}
" 2>/dev/null; do
    counter=$((counter+1))
    if [ $counter -gt 60 ]; then
        echo "❌ MySQL connection timeout after 2 minutes"
        exit 1
    fi
    echo "   Waiting for MySQL... ($counter seconds)"
    sleep 2
done

echo "✅ MySQL is ready!"

# Install Composer dependencies
echo "📦 Installing/updating Composer dependencies..."
composer install --no-interaction --prefer-dist --optimize-autoloader || {
    echo "⚠️  Composer install had issues, but continuing..."
}

# Run migrations
echo "🗄️  Running database migrations..."
php /var/www/html/database/migrate.php || {
    echo "⚠️  Migrations had issues, but continuing..."
}

# Run seeds (only if tables are empty to avoid duplicates)
echo "🌱 Seeding database..."
php /var/www/html/database/seeds/Seeder.php || {
    echo "⚠️  Seeding had issues, but continuing..."
}

# Fix storage permissions
echo "🔧 Setting storage permissions..."
chown -R www-data:www-data /var/www/html/storage 2>/dev/null || true
chmod -R 775 /var/www/html/storage 2>/dev/null || true

echo "✅ Initialization complete!"

# Start Apache
exec apache2-foreground

