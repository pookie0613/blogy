<?php

namespace App\Controllers;

use App\Services\PostService;

class PostController extends Controller
{
    private PostService $postService;

    public function __construct()
    {
        parent::__construct();
        $this->postService = new PostService();
    }

    public function show(string $id): void
    {
        $postId = (int) $id;
        $data = $this->postService->getPostById($postId);
        
        if (!$data) {
            http_response_code(404);
            echo 'Post not found';
            return;
        }
        
        // Convert objects to arrays for template
        $relatedPosts = [];
        foreach ($data['related_posts'] as $relatedPost) {
            $relatedPosts[] = $relatedPost->toArray();
        }
        
        $postArray = $data['post']->toArray();
        
        $this->render('pages/post.tpl', [
            'post' => $postArray,
            'related_posts' => $relatedPosts,
        ]);
    }
}

