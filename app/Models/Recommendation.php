<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model {
    use HasFactory;

    protected $fillable = [
        'user_id',
        'job_id',
        'score',
        'matching_skills',
        'explanation',
        'is_viewed',
        'is_dismissed',
        'generated_at',
    ];

    protected $casts = [
        'score' => 'decimal:2',
        'matching_skills' => 'array',
        'is_viewed' => 'boolean',
        'is_dismissed' => 'boolean',
        'generated_at' => 'datetime',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_dismissed', false);
    }

    public function scopeUnviewed($query)
    {
        return $query->where('is_viewed', false);
    }

    public function scopeHighScore($query, float $minScore = 70.0)
    {
        return $query->where('score', '>=', $minScore);
    }

    // Methods
    public function markAsViewed(): void
    {
        $this->is_viewed = true;
        $this->save();
    }

    public function dismiss(): void
    {
        $this->is_dismissed = true;
        $this->save();
    }
}
