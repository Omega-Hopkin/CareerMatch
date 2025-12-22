<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'company_name',
        'company_description',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function studentProfile() {
        return $this->hasOne(StudentProfile::class, 'user_id');
    }

    public function postedJobs() {
        return $this->hasMany(Job::class, 'recruiter_id');
    }

    public function applications() {
        return $this->hasMany(Application::class, 'student_id');
    }

    public function reviewedApplications() {
        return $this->hasMany(Application::class, 'reviewed_by');
    }

    public function recommendations() {
        return $this->hasMany(Recommendation::class);
    }

    public function notifications() {
        return $this->hasMany(Notification::class);
    }

    public function moderatedJobs() {
        return $this->hasMany(Job::class, 'moderated_by');
    }

    //scopes
    public function scopeStudents($query) {
        return $query->where('role', 'STUDENT');
    }

    public function scopeRecruiters($query) {
        return $query->where('role', 'RECRUITER');
    }

    public function scopeAdmins($query) {
        return $query->where('role', 'ADMIN');
    }

    //helpers
    public function isStudent(): bool {
        return $this->role === 'STUDENT';
    }

    public function isRecruiter(): bool {
        return $this->role === 'RECRUITER';
    }

    public function isAdmin(): bool {
        return $this->role === 'ADMIN';
    }
}
