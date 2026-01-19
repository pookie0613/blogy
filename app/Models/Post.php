<?php

namespace App\Models;

class Post
{
    public int $id;
    public string $image;
    public string $title;
    public string $description;
    public string $content;
    public int $view_count;
    public string $created_at;
    public ?string $updated_at;
    public array $categories = [];

    public function __construct(array $data = [])
    {
        if (!empty($data)) {
            $this->id = (int) $data['id'];
            $this->image = $data['image'] ?? '';
            $this->title = $data['title'];
            $this->description = $data['description'];
            $this->content = $data['content'];
            $this->view_count = (int) ($data['view_count'] ?? 0);
            $this->created_at = $data['created_at'] ?? '';
            $this->updated_at = $data['updated_at'] ?? null;
        }
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'image' => $this->image,
            'title' => $this->title,
            'description' => $this->description,
            'content' => $this->content,
            'view_count' => $this->view_count,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'categories' => array_map(function ($category) {
                return $category instanceof Category ? $category->toArray() : $category;
            }, $this->categories),
        ];
    }
}

