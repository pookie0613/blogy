<?php

use App\Helpers\Env;

// Ensure .env is loaded
if (!class_exists(\App\Helpers\Env::class)) {
    require_once __DIR__ . '/../app/Helpers/Env.php';
}
\App\Helpers\Env::load();

return [
    'host' => Env::get('DB_HOST', 'mysql'),
    'database' => Env::get('DB_DATABASE', 'blog_db'),
    'username' => Env::get('DB_USERNAME', 'blog_user'),
    'password' => Env::get('DB_PASSWORD', 'blog_password'),
    'charset' => Env::get('DB_CHARSET', 'utf8mb4'),
];

