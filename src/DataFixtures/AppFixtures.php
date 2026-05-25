<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Créer les catégories
        $categories = [
            ['name' => 'Electronics'],
            ['name' => 'Fashion'],
            ['name' => 'Home & Garden'],
            ['name' => 'Sports & Fitness'],
            ['name' => 'Books'],
            ['name' => 'Beauty & Health'],
        ];

        $categoryObjects = [];
        foreach ($categories as $cat) {
            $category = new Category();
            $category->setName($cat['name']);
            $manager->persist($category);
            $categoryObjects[] = $category;
        }

        // Créer les produits
        $products = [
            ['name' => 'Wireless Headphones', 'description' => 'Premium noise cancellation headphones.', 'price' => 79.99, 'category' => 0],
            ['name' => 'Bluetooth Speaker', 'description' => 'Portable bluetooth speaker.', 'price' => 59.99, 'category' => 0],
            ['name' => 'Wireless Mouse', 'description' => 'Ergonomic wireless mouse.', 'price' => 29.99, 'category' => 0],
            ['name' => 'Mechanical Keyboard', 'description' => 'RGB mechanical keyboard.', 'price' => 89.99, 'category' => 0],
            ['name' => 'Classic Leather Jacket', 'description' => 'Premium leather jacket.', 'price' => 149.99, 'category' => 1],
            ['name' => 'Running Shoes', 'description' => 'Comfortable running shoes.', 'price' => 99.99, 'category' => 1],
            ['name' => 'Smart Plant Sensor', 'description' => 'Monitor your plants health.', 'price' => 34.99, 'category' => 2],
            ['name' => 'Yoga Mat Premium', 'description' => 'Non-slip yoga mat.', 'price' => 29.99, 'category' => 3],
            ['name' => 'Web Development Guide', 'description' => 'Complete web development book.', 'price' => 24.99, 'category' => 4],
            ['name' => 'Face Cream SPF50', 'description' => 'Daily moisturizing face cream.', 'price' => 19.99, 'category' => 5],
        ];

        foreach ($products as $prod) {
            $product = new Product();
            $product->setName($prod['name']);
            $product->setDescription($prod['description']);
            $product->setPrice($prod['price']);
            $product->setCategory($categoryObjects[$prod['category']]);
            $manager->persist($product);
        }

        $manager->flush();
    }
}