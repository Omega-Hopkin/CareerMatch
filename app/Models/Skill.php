<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model {
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
    ];

    // Scopes
    public function scopeSearch($query, string $searchQuery) {
        return $query->where('name', 'like', "%{$searchQuery}%");
    }

    public function scopeByCategory($query, string $category) {
        return $query->where('category', $category);
    }
}
