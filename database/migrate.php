<?php

// Load environment variables
require_once __DIR__ . '/../app/Helpers/Env.php';
\App\Helpers\Env::load();

require_once __DIR__ . '/../vendor/autoload.php';

$migrations = [
    '001_create_categories.php',
    '002_create_posts.php',
    '003_create_post_categories.php',
];

echo "Running migrations...\n\n";

foreach ($migrations as $migration) {
    $path = __DIR__ . '/migrations/' . $migration;
    if (file_exists($path)) {
        echo "Running {$migration}...\n";
        require $path;
        echo "\n";
    } else {
        echo "Warning: Migration file {$migration} not found.\n";
    }
}

echo "All migrations completed.\n";

