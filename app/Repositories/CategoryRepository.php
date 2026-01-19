<?php

namespace App\Repositories;

use App\Database\Database;
use App\Models\Category;
use PDO;

class CategoryRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM categories ORDER BY name ASC');
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return array_map(function ($row) {
            return new Category($row);
        }, $results);
    }

    public function findById(int $id): ?Category
    {
        $stmt = $this->db->prepare('SELECT * FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $data ? new Category($data) : null;
    }

    public function findWithPostCount(): array
    {
        $stmt = $this->db->query('
            SELECT 
                c.*,
                COUNT(pc.post_id) as post_count
            FROM categories c
            LEFT JOIN post_categories pc ON c.id = pc.category_id
            GROUP BY c.id
            HAVING post_count > 0
            ORDER BY c.name ASC
        ');
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return array_map(function ($row) {
            $category = new Category($row);
            return [
                'category' => $category,
                'post_count' => (int) $row['post_count']
            ];
        }, $results);
    }

    public function create(array $data): Category
    {
        $stmt = $this->db->prepare('
            INSERT INTO categories (name, description, created_at) 
            VALUES (?, ?, NOW())
        ');
        $stmt->execute([$data['name'], $data['description']]);
        
        $id = (int) $this->db->lastInsertId();
        return $this->findById($id);
    }
}

