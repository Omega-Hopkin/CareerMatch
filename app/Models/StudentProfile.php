<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentProfile extends Model {
    use HasFactory;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'filiere',
        'year',
        'bio',
        'location',
        'cv_url',
        'phone',
        'skills',
        'langues',
        'preference_travail',
    ];

    protected $casts = [
        'skills' => 'array',
        'langues' => 'array',
    ];

    // Relations
    public function user() {
        return $this->belongsTo(User::class);
    }

    public function experiences() {
        return $this->hasMany(Experience::class, 'profile_id');
    }

    // Methods
    public function getFullNameAttribute(): string {
        return "{$this->first_name} {$this->last_name}";
    }

    public function addSkill(string $name, string $level): void {
        $skills = $this->skills ?? [];
        $skills[] = ['name' => $name, 'level' => $level];
        $this->skills = $skills;
        $this->save();
    }

    public function removeSkill(string $skillName): void {
        $skills = $this->skills ?? [];
        $this->skills = array_values(array_filter($skills, function ($skill) use ($skillName) {
            return $skill['name'] !== $skillName;
        }));
        $this->save();
    }

    public function uploadCV($file): string {
        $path = $file->store('cvs', 'public');
        $this->cv_url = $path;
        $this->save();
        return $path;
    }
}
