<?php

use App\Helpers\Env;

// Ensure .env is loaded
if (!class_exists(\App\Helpers\Env::class)) {
    require_once __DIR__ . '/../app/Helpers/Env.php';
}
\App\Helpers\Env::load();

return [
    'name' => Env::get('APP_NAME', 'Blogy'),
    'base_url' => Env::get('APP_BASE_URL', 'http://localhost:8080'),
    'timezone' => Env::get('APP_TIMEZONE', 'UTC'),
];

