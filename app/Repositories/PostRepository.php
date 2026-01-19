<?php

namespace App\Repositories;

use App\Database\Database;
use App\Models\Post;
use PDO;

class PostRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findById(int $id): ?Post
    {
        $stmt = $this->db->prepare('
            SELECT * FROM posts WHERE id = ?
        ');
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$data) {
            return null;
        }

        $post = new Post($data);
        $post->categories = $this->getPostCategories($id);
        
        return $post;
    }

    public function findByCategory(int $categoryId, string $sort = 'created_at', string $order = 'DESC', int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;
        
        $validSorts = ['created_at', 'view_count'];
        $sort = in_array($sort, $validSorts) ? $sort : 'created_at';
        $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';
        
        $stmt = $this->db->prepare("
            SELECT DISTINCT p.*
            FROM posts p
            INNER JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id = ?
            ORDER BY p.{$sort} {$order}
            LIMIT ? OFFSET ?
        ");
        
        $stmt->execute([$categoryId, $perPage, $offset]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return array_map(function ($row) {
            $post = new Post($row);
            $post->categories = $this->getPostCategories($post->id);
            return $post;
        }, $results);
    }

    public function countByCategory(int $categoryId): int
    {
        $stmt = $this->db->prepare('
            SELECT COUNT(DISTINCT p.id) as total
            FROM posts p
            INNER JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id = ?
        ');
        $stmt->execute([$categoryId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return (int) $result['total'];
    }

    public function findLatestByCategory(int $categoryId, int $limit = 3): array
    {
        $stmt = $this->db->prepare("
            SELECT DISTINCT p.*
            FROM posts p
            INNER JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id = ?
            ORDER BY p.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$categoryId, $limit]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return array_map(function ($row) {
            $post = new Post($row);
            $post->categories = $this->getPostCategories($post->id);
            return $post;
        }, $results);
    }

    public function findRelated(int $postId, array $categoryIds, int $limit = 3): array
    {
        if (empty($categoryIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));
        
        $stmt = $this->db->prepare("
            SELECT DISTINCT p.*
            FROM posts p
            INNER JOIN post_categories pc ON p.id = pc.post_id
            WHERE p.id != ? AND pc.category_id IN ({$placeholders})
            ORDER BY p.created_at DESC
            LIMIT ?
        ");
        
        $params = array_merge([$postId], $categoryIds, [$limit]);
        $stmt->execute($params);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return array_map(function ($row) {
            $post = new Post($row);
            $post->categories = $this->getPostCategories($post->id);
            return $post;
        }, $results);
    }

    public function incrementViewCount(int $id): void
    {
        $stmt = $this->db->prepare('
            UPDATE posts SET view_count = view_count + 1 WHERE id = ?
        ');
        $stmt->execute([$id]);
    }

    public function create(array $data): Post
    {
        $stmt = $this->db->prepare('
            INSERT INTO posts (image, title, description, content, view_count, created_at) 
            VALUES (?, ?, ?, ?, 0, NOW())
        ');
        $stmt->execute([
            $data['image'],
            $data['title'],
            $data['description'],
            $data['content']
        ]);
        
        $id = (int) $this->db->lastInsertId();
        
        if (!empty($data['category_ids'])) {
            $this->attachCategories($id, $data['category_ids']);
        }
        
        return $this->findById($id);
    }

    private function getPostCategories(int $postId): array
    {
        $stmt = $this->db->prepare('
            SELECT c.*
            FROM categories c
            INNER JOIN post_categories pc ON c.id = pc.category_id
            WHERE pc.post_id = ?
        ');
        $stmt->execute([$postId]);
        
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return array_map(function ($row) {
            return new \App\Models\Category($row);
        }, $results);
    }

    private function attachCategories(int $postId, array $categoryIds): void
    {
        $stmt = $this->db->prepare('
            INSERT INTO post_categories (post_id, category_id) 
            VALUES (?, ?)
        ');
        
        foreach ($categoryIds as $categoryId) {
            $stmt->execute([$postId, $categoryId]);
        }
    }
}

