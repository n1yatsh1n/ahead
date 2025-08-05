<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Animal extends Model
{
    protected $fillable = [
        'species',
        'name',
        'age',
        'description',
        'image',
        'cage_id',
    ];

    /**
     * Получить клетку, в которой находится животное
     */
    public function cage(): BelongsTo
    {
        return $this->belongsTo(Cage::class);
    }

    /**
     * Получить URL изображения животного
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/default-animal.jpg');
    }

    /**
     * Проверить, есть ли изображение у животного
     */
    public function hasImage(): bool
    {
        return !empty($this->image);
    }
}
