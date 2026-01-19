<?php

namespace App\Controllers;

use App\Services\CategoryService;

class CategoryController extends Controller
{
    private CategoryService $categoryService;

    public function __construct()
    {
        parent::__construct();
        $this->categoryService = new CategoryService();
    }

    public function show(string $id): void
    {
        $categoryId = (int) $id;
        $sort = $_GET['sort'] ?? 'created_at';
        $order = $_GET['order'] ?? 'DESC';
        $page = max(1, (int) ($_GET['page'] ?? 1));
        
        $data = $this->categoryService->getCategoryWithPosts($categoryId, $sort, $order, $page, 10);
        
        if (!$data) {
            http_response_code(404);
            echo 'Category not found';
            return;
        }
        
        // Convert objects to arrays for template
        $posts = [];
        foreach ($data['posts'] as $post) {
            $posts[] = $post->toArray();
        }
        
        $this->render('pages/category.tpl', [
            'category' => $data['category']->toArray(),
            'posts' => $posts,
            'pagination' => $data['pagination'],
        ]);
    }
}

