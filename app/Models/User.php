<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'profile_image',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Scope for admin users (super-admin and manager)
    public function scopeAdmins($query)
    {
        return $query->role(['super-admin', 'manager','admin']);
    }

    // Scope for students only
    public function scopeStudents($query)
    {
        return $query->role('student');
    }

    // Check if user is admin
    public function isAdmin(): bool
    {
        return $this->hasAnyRole(['super-admin', 'manager']);
    }

    // Check if user is super admin
    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super-admin');
    }

    // Check if user is manager
    public function isManager(): bool
    {
        return $this->hasRole('manager');
    }

    // Check if user is student
    public function isStudent(): bool
    {
        return $this->hasRole('student');
    }

    /**
     * Courses assigned to this student (many-to-many)
     */
    public function courses()
    {
        return $this->belongsToMany(\App\Models\Course::class, 'course_student', 'student_id', 'course_id')
                    ->withTimestamps();
    }

    public function purchases()
    {
        return $this->hasMany(\App\Models\Purchase::class);
    }

    public function examRegistrations() {
        return $this->hasMany(\App\Models\ExamRegistration::class, 'student_id');
    }
    
    public function examDates()
    {
        return $this->belongsToMany(ExamDate::class, 'exam_student', 'student_id', 'exam_date_id')
                    ->withPivot('status')
                    ->withTimestamps();
    }



}