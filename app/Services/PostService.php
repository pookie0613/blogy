<?php

namespace App\Services;

use App\Repositories\PostRepository;

class PostService
{
    private PostRepository $postRepository;

    public function __construct()
    {
        $this->postRepository = new PostRepository();
    }

    public function getPostById(int $id): ?array
    {
        $post = $this->postRepository->findById($id);
        
        if (!$post) {
            return null;
        }
        
        $this->postRepository->incrementViewCount($id);
        $post->view_count++;
        
        $categoryIds = array_map(function ($category) {
            return $category->id;
        }, $post->categories);
        
        $relatedPosts = $this->postRepository->findRelated($id, $categoryIds, 3);
        
        return [
            'post' => $post,
            'related_posts' => $relatedPosts,
        ];
    }
}

