<?php

namespace App\Services;

use App\Repositories\CategoryRepository;
use App\Repositories\PostRepository;

class CategoryService
{
    private CategoryRepository $categoryRepository;
    private PostRepository $postRepository;

    public function __construct()
    {
        $this->categoryRepository = new CategoryRepository();
        $this->postRepository = new PostRepository();
    }

    public function getAllCategoriesWithPosts(): array
    {
        $categories = $this->categoryRepository->findWithPostCount();
        
        $result = [];
        foreach ($categories as $item) {
            $category = $item['category'];
            $latestPosts = $this->postRepository->findLatestByCategory($category->id, 3);
            
            $result[] = [
                'category' => $category,
                'latest_posts' => $latestPosts,
            ];
        }
        
        return $result;
    }

    public function getCategoryWithPosts(int $categoryId, string $sort = 'created_at', string $order = 'DESC', int $page = 1, int $perPage = 10): ?array
    {
        $category = $this->categoryRepository->findById($categoryId);
        
        if (!$category) {
            return null;
        }
        
        $posts = $this->postRepository->findByCategory($categoryId, $sort, $order, $page, $perPage);
        $total = $this->postRepository->countByCategory($categoryId);
        $totalPages = ceil($total / $perPage);
        
        return [
            'category' => $category,
            'posts' => $posts,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'total' => $total,
                'per_page' => $perPage,
            ],
        ];
    }
}

