<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'author',
    'publisher',
    'year',
    'isbn',
    'category',
    'stock',
    'cover_url',
    'description',
])]
class Book extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'stock' => 'integer',
        ];
    }

    public function scopeSearch($query, ?string $term)
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $needle = '%' . mb_strtolower($term) . '%';

        return $query->where(function ($q) use ($needle) {
            $q->whereRaw('LOWER(title) LIKE ?', [$needle])
                ->orWhereRaw('LOWER(author) LIKE ?', [$needle])
                ->orWhereRaw('LOWER(isbn) LIKE ?', [$needle]);
        });
    }

    public function scopeCategory($query, ?string $category)
    {
        $category = trim((string) $category);

        if ($category === '') {
            return $query;
        }

        return $query->where('category', $category);
    }
}
