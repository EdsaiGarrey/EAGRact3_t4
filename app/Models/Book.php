<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'category_id',
    'title',
    'isbn',
    'publication_year',
    'stock',
    'price',
    'description',
])]
class Book extends Model
{
    use HasFactory;

    /**
     * Un libro pertenece a una categoría.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Un libro puede tener muchos autores.
     */
    public function authors(): BelongsToMany
    {
        return $this
            ->belongsToMany(Author::class)
            ->withTimestamps();
    }

    /**
     * Conversiones automáticas de tipos.
     */
    protected function casts(): array
    {
        return [
            'publication_year' => 'integer',
            'stock' => 'integer',
            'price' => 'decimal:2',
        ];
    }
}