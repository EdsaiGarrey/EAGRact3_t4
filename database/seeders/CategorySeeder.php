<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Programación',
                'description' =>
                    'Libros sobre lenguajes y desarrollo de software.',
            ],
            [
                'name' => 'Bases de datos',
                'description' =>
                    'Diseño, administración y consulta de bases de datos.',
            ],
            [
                'name' => 'Redes',
                'description' =>
                    'Comunicación, infraestructura y protocolos de red.',
            ],
            [
                'name' => 'Inteligencia artificial',
                'description' =>
                    'Aprendizaje automático y sistemas inteligentes.',
            ],
            [
                'name' => 'Ciberseguridad',
                'description' =>
                    'Protección de sistemas, redes e información.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}

