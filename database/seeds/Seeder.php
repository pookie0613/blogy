<?php

// Load environment variables
require_once __DIR__ . '/../../app/Helpers/Env.php';
\App\Helpers\Env::load();

require_once __DIR__ . '/../../vendor/autoload.php';

use App\Repositories\CategoryRepository;
use App\Repositories\PostRepository;

class Seeder
{
    private CategoryRepository $categoryRepository;
    private PostRepository $postRepository;

    public function __construct()
    {
        $this->categoryRepository = new CategoryRepository();
        $this->postRepository = new PostRepository();
    }

    public function seed(): void
    {
        echo "Starting database seeding...\n";

        // Check if data already exists
        $existingCategories = $this->categoryRepository->findAll();
        if (!empty($existingCategories)) {
            echo "Database already contains data. Skipping seed.\n";
            return;
        }

        $categories = $this->seedCategories();
        $this->seedPosts($categories);

        echo "Database seeding completed successfully.\n";
    }

    private function seedCategories(): array
    {
        $categoryNames = [
            'Technology', 'Science', 'Health', 'Travel', 'Food', 'Sports',
            'Business', 'Education', 'Art', 'Music', 'Literature', 'History',
            'Nature', 'Photography', 'Fashion'
        ];

        $descriptions = [
            'Exploring the latest innovations and tech trends.',
            'Discovering the wonders of science and research.',
            'Tips and insights for a healthy lifestyle.',
            'Adventures and destinations around the world.',
            'Delicious recipes and culinary experiences.',
            'News and updates from the world of sports.',
            'Business strategies and market insights.',
            'Learning resources and educational content.',
            'Creative expressions and artistic endeavors.',
            'Melodies, rhythms, and musical discoveries.',
            'Books, stories, and literary discussions.',
            'Exploring the past and historical events.',
            'The beauty of nature and wildlife.',
            'Capturing moments through the lens.',
            'Style trends and fashion inspiration.'
        ];

        $categories = [];
        for ($i = 0; $i < count($categoryNames); $i++) {
            $data = [
                'name' => $categoryNames[$i],
                'description' => $descriptions[$i]
            ];
            $category = $this->categoryRepository->create($data);
            $categories[] = $category;
            echo "Created category: {$category->name}\n";
        }

        return $categories;
    }

    private function seedPosts(array $categories): void
    {
        $imageIds = [
            '1564222257344-763013b351d0', '1492633423870-43d1cd2775eb', '1511920170033-f8396924c348',
            '1506905925346-21bda4d32df4', '1518791841217-8f162f1e1131', '1499750310107-5fef28a66643',
            '1481627834876-b7833e8f5570', '1504198453319-5ce911bafcde', '1434030216411-0b793f4b4173',
            '1494544618659-062f72441335', '1506905925346-21bda4d32df4', '1518791841217-8f162f1e1131',
            '1499750310107-5fef28a66643', '1481627834876-b7833e8f5570', '1504198453319-5ce911bafcde',
            '1434030216411-0b793f4b4173', '1494544618659-062f72441335', '1506905925346-21bda4d32df4',
            '1518791841217-8f162f1e1131', '1499750310107-5fef28a66643', '1481627834876-b7833e8f5570',
            '1504198453319-5ce911bafcde', '1434030216411-0b793f4b4173', '1494544618659-062f72441335',
            '1506905925346-21bda4d32df4', '1518791841217-8f162f1e1131', '1499750310107-5fef28a66643'
        ];

        $titles = [
            'Exploring New Horizons', 'The Future of Innovation', 'Discovering Hidden Gems',
            'Mastering the Art', 'Breaking New Ground', 'Journey Through Time',
            'Unveiling Secrets', 'The Power of Knowledge', 'Creative Expressions',
            'Nature\'s Wonders', 'Digital Transformation', 'Cultural Insights',
            'Scientific Breakthroughs', 'Artistic Endeavors', 'Historical Perspectives',
            'Modern Solutions', 'Traditional Wisdom', 'Innovative Approaches',
            'Global Perspectives', 'Local Discoveries', 'Expert Analysis',
            'Beginner\'s Guide', 'Advanced Techniques', 'Practical Tips',
            'Theoretical Concepts', 'Real-World Applications', 'Case Studies',
            'Best Practices', 'Common Mistakes', 'Success Stories'
        ];

        $descriptions = [
            'An in-depth look at the latest trends and developments.',
            'Exploring innovative solutions to modern challenges.',
            'Discovering new perspectives and insights.',
            'A comprehensive guide to understanding complex topics.',
            'Practical advice for everyday situations.',
            'Expert opinions and professional recommendations.',
            'Breaking down complex concepts into simple terms.',
            'Real-world examples and case studies.',
            'Tips and tricks from industry professionals.',
            'Understanding the fundamentals and beyond.'
        ];

        $content = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.';

        $postCount = 0;
        $postsPerCategory = 25;

        // Generate 25 posts for each category
        foreach ($categories as $categoryIndex => $category) {
            for ($i = 0; $i < $postsPerCategory; $i++) {
                $titleIndex = ($categoryIndex * $postsPerCategory + $i) % count($titles);
                $imageIndex = ($categoryIndex * $postsPerCategory + $i) % count($imageIds);
                $descIndex = ($categoryIndex * $postsPerCategory + $i) % count($descriptions);

                // Some posts belong to multiple categories (every 5th post)
                $categoryIds = [$category->id];
                if ($i % 5 === 0 && $categoryIndex < count($categories) - 1) {
                    $categoryIds[] = $categories[$categoryIndex + 1]->id;
                }

                $data = [
                    'image' => "https://images.unsplash.com/photo-{$imageIds[$imageIndex]}?w=800",
                    'title' => "{$titles[$titleIndex]} - Part " . ($i + 1),
                    'description' => $descriptions[$descIndex],
                    'content' => $content,
                    'category_ids' => $categoryIds
                ];

                $post = $this->postRepository->create($data);
                $postCount++;
                
                if ($postCount % 10 === 0) {
                    echo "Created {$postCount} posts...\n";
                }
            }
            echo "Created {$postsPerCategory} posts for category: {$category->name}\n";
        }

        echo "Total posts created: {$postCount}\n";
    }
}

$seeder = new Seeder();
$seeder->seed();

