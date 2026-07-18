<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = Category::query()
            ->pluck('id');

        $authorIds = Author::query()
            ->pluck('id');

        $books = Book::factory()
            ->count(20)
            ->state(function (array $attributes) use ($categoryIds) {
                return [
                    'category_id' => $categoryIds->random(),
                ];
            })
            ->create();

        foreach ($books as $book) {
            $cantidadAutores = random_int(1, 3);

            $autoresSeleccionados = $authorIds
                ->shuffle()
                ->take($cantidadAutores)
                ->values()
                ->all();

            $book->authors()->sync(
                $autoresSeleccionados
            );
        }
    }
}
