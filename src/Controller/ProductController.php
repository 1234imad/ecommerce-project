<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends AbstractController
{
    private $products = [
        1 => ['id' => 1, 'name' => 'Wireless Headphones', 'price' => 79.99, 'category' => 'Electronics', 'description' => 'Premium sound quality with noise cancellation.', 'slug' => 'wireless-headphones'],
        2 => ['id' => 2, 'name' => 'Classic Leather Jacket', 'price' => 149.99, 'category' => 'Fashion', 'description' => 'Genuine leather jacket.', 'slug' => 'classic-leather-jacket'],
        3 => ['id' => 3, 'name' => 'Smart Plant Sensor', 'price' => 34.99, 'category' => 'Home & Garden', 'description' => 'Monitor your plants health.', 'slug' => 'smart-plant-sensor'],
        4 => ['id' => 4, 'name' => 'Yoga Mat Premium', 'price' => 29.99, 'category' => 'Sports', 'description' => 'Eco-friendly mat.', 'slug' => 'yoga-mat-premium'],
        5 => ['id' => 5, 'name' => 'Bluetooth Speaker', 'price' => 59.99, 'category' => 'Electronics', 'description' => 'Portable speaker.', 'slug' => 'bluetooth-speaker'],
        6 => ['id' => 6, 'name' => 'Web Development Guide', 'price' => 24.99, 'category' => 'Books', 'description' => 'Complete guide.', 'slug' => 'web-development-guide'],
    ];

    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('pages/index.html.twig', [
            'products' => $this->products
        ]);
    }

    #[Route('/product/{slug}', name: 'app_product_show')]
    public function show(string $slug): Response
    {
        foreach ($this->products as $product) {
            if ($product['slug'] === $slug) {
                return $this->render('pages/product_details.html.twig', [
                    'product' => $product
                ]);
            }
        }
        throw $this->createNotFoundException('Product not found');
    }
}
