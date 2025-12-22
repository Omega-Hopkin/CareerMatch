<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model {
    use HasFactory;

    protected $fillable = [
        'job_id',
        'student_id',
        'reviewed_by',
        'status',
        'cv_snapshot_url',
        'cover_letter',
        'recruiter_notes',
        'reviewed_at',
        'applied_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'applied_at' => 'datetime',
    ];

    // Relations
    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function student() {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function reviewer() {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Scopes
    public function scopePending($query) {
        return $query->where('status', 'PENDING');
    }

    public function scopeReviewed($query)
    {
        return $query->whereIn('status', ['REVIEWED', 'ACCEPTED', 'REJECTED']);
    }

    // Methods
    public function withdraw(): bool
    {
        if (!$this->canWithdraw()) {
            return false;
        }

        $this->status = 'WITHDRAWN';
        return $this->save();
    }

    public function canWithdraw(): bool
    {
        return in_array($this->status, ['PENDING', 'REVIEWED']);
    }

    public function updateStatus(string $status, ?string $notes = null): void
    {
        $this->status = $status;
        $this->recruiter_notes = $notes;
        $this->reviewed_at = now();
        $this->save();
    }
}
