<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop HP 15-fd0090la',
                'category' => 'Para estudiar',
                'brand' => 'HP',
                'description' => 'Laptop ideal para clases, tareas y trabajo diario.',
                'specs' => 'Intel Core i3 - 8GB RAM - 512GB SSD - 15.6" FHD',
                'price' => 1299,
                'image' => 'images/laptop.png',
                'badge' => 'ESTUDIANTE',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Lenovo V14 G4',
                'category' => 'Para oficina',
                'brand' => 'Lenovo',
                'description' => 'Equipo confiable para productividad y oficina.',
                'specs' => 'Intel Core i5 - 8GB RAM - 512GB SSD - 14" FHD',
                'price' => 1699,
                'image' => 'images/laptop.jpg',
                'badge' => 'OFICINA',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'ASUS TUF Gaming F15',
                'category' => 'Zona gamer',
                'brand' => 'ASUS',
                'description' => 'Potencia para juegos, edición y alto rendimiento.',
                'specs' => 'Intel Core i5 - 16GB RAM - 512GB SSD - RTX 3050',
                'price' => 3299,
                'image' => 'images/amd.jpg',
                'badge' => 'GAMER',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'ASUS Vivobook Pro 15',
                'category' => 'Para diseño',
                'brand' => 'ASUS',
                'description' => 'Rendimiento superior para diseño, edición y CAD.',
                'specs' => 'Intel Core i7 - 16GB RAM - 512GB SSD - 15.6" FHD',
                'price' => 3999,
                'image' => 'images/laptop.png',
                'badge' => 'DISEÑO',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Monitor Samsung 24"',
                'category' => 'Entretenimiento',
                'brand' => 'Samsung',
                'description' => 'Monitor para trabajo, películas y entretenimiento.',
                'specs' => 'Full HD - 75Hz - IPS',
                'price' => 499,
                'image' => 'images/laptop.jpg',
                'badge' => 'ENTRETENIMIENTO',
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'name' => 'Cámara Hikvision 2MP',
                'category' => 'Seguridad',
                'brand' => 'Hikvision',
                'description' => 'Cámara para vigilancia de hogares y negocios.',
                'specs' => '1080p - Exterior IP67 - Visión nocturna IR 30m',
                'price' => 159,
                'image' => 'images/ojo.jpg',
                'badge' => 'SEGURIDAD',
                'is_featured' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Impresora Epson L3250',
                'category' => 'Impresoras y accesorios',
                'brand' => 'Epson',
                'description' => 'Impresora multifuncional para casa u oficina.',
                'specs' => 'WiFi - Impresión - Copia - Escaneo',
                'price' => 699,
                'image' => 'images/impe.jpg',
                'badge' => 'IMPRESORAS',
                'is_featured' => true,
                'sort_order' => 7,
            ],
            [
                'name' => 'Audífonos Logitech G435',
                'category' => 'Impresoras y accesorios',
                'brand' => 'Logitech',
                'description' => 'Audífonos inalámbricos livianos para juegos y llamadas.',
                'specs' => 'Inalámbricos - Lightspeed - Sonido envolvente',
                'price' => 299,
                'image' => 'images/laptop.png',
                'badge' => 'ACCESORIOS',
                'is_featured' => false,
                'sort_order' => 8,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }
    }
}
