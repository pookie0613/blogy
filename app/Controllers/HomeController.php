<?php

namespace App\Controllers;

use App\Services\CategoryService;

class HomeController extends Controller
{
    private CategoryService $categoryService;

    public function __construct()
    {
        parent::__construct();
        $this->categoryService = new CategoryService();
    }

    public function index(): void
    {
        $categoriesWithPosts = $this->categoryService->getAllCategoriesWithPosts();
        
        // Convert objects to arrays for template
        $categoriesData = [];
        foreach ($categoriesWithPosts as $item) {
            $posts = [];
            foreach ($item['latest_posts'] as $post) {
                $posts[] = $post->toArray();
            }
            $categoriesData[] = [
                'category' => $item['category']->toArray(),
                'latest_posts' => $posts,
            ];
        }
        
        $this->render('pages/home.tpl', [
            'categories' => $categoriesData,
        ]);
    }
}

