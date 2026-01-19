<?php

namespace App\Models;

class Category
{
    public int $id;
    public string $name;
    public string $description;
    public string $created_at;
    public ?string $updated_at;

    public function __construct(array $data = [])
    {
        if (!empty($data)) {
            $this->id = (int) $data['id'];
            $this->name = $data['name'];
            $this->description = $data['description'];
            $this->created_at = $data['created_at'] ?? '';
            $this->updated_at = $data['updated_at'] ?? null;
        }
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

