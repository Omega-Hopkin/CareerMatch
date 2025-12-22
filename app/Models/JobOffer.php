<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobOffer extends Model {
    use HasFactory;

    protected $fillable = [
        'recruiter_id',
        'moderated_by',
        'moderated_at',
        'title',
        'description',
        'type',
        'contract_duration',
        'location',
        'remote_possible',
        'experience_required',
        'education_level',
        'is_active',
        'status',
        'applications_count',
        'views_count',
        'required_skills',
        'expires_at',
    ];

    protected $casts = [
        'remote_possible' => 'boolean',
        'is_active' => 'boolean',
        'required_skills' => 'array',
        'moderated_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    // Relations
    public function recruiter(){
        return $this->belongsTo(User::class, 'recruiter_id');
    }

    public function moderator()
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function recommendations()
    {
        return $this->hasMany(Recommendation::class);
    }

    public function savedByStudents()
    {
        return $this->belongsToMany(User::class, 'saved_jobs', 'job_id', 'student_id')
                    ->withTimestamps()
                    ->withPivot('saved_at');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where('status', 'PUBLISHED');
    }

    public function scopeNotExpired($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', Carbon::now());
        });
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeRemote($query)
    {
        return $query->where('remote_possible', true);
    }

    // Methods
    public function publish(): bool
    {
        $this->status = 'PUBLISHED';
        $this->is_active = true;
        return $this->save();
    }

    public function close(): bool
    {
        $this->status = 'CLOSED';
        $this->is_active = false;
        return $this->save();
    }

    public function archive(): bool
    {
        $this->status = 'ARCHIVED';
        $this->is_active = false;
        return $this->save();
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }
}
