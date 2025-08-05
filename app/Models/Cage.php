<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cage extends Model
{
    protected $fillable = [
        'name',
        'capacity',
    ];

    /**
     * Получить животных в этой клетке
     */
    public function animals(): HasMany
    {
        return $this->hasMany(Animal::class);
    }

    /**
     * Получить количество животных в клетке
     */
    public function getAnimalsCountAttribute(): int
    {
        return $this->animals()->count();
    }

    /**
     * Проверить, есть ли свободное место в клетке
     */
    public function hasAvailableSpace(): bool
    {
        return $this->animals_count < $this->capacity;
    }

    /**
     * Получить количество свободных мест
     */
    public function getAvailableSpaceAttribute(): int
    {
        return $this->capacity - $this->animals_count;
    }
}
