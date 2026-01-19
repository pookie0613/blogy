<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use App\Database\Database;

$db = Database::getConnection();

$db->exec("
    CREATE TABLE IF NOT EXISTS posts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        image VARCHAR(500),
        title VARCHAR(255) NOT NULL,
        description TEXT,
        content TEXT NOT NULL,
        view_count INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_created_at (created_at),
        INDEX idx_view_count (view_count)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");

echo "Posts table created successfully.\n";

