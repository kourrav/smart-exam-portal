<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Course extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'course_id',
        'title',
        'slug',
        'description',
        'category_id',
        'image',
        'price',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::creating(function ($course) {
            if (empty($course->slug) && !empty($course->title)) {
                $course->slug = Str::slug($course->title);
            }
        });

        static::updating(function ($course) {
            if ($course->isDirty('title')) {
                $course->slug = Str::slug($course->title);
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(\App\Models\Category::class);
    }

    public function scopeSearch($query, $term)
    {
        if (! $term) return $query;
        return $query->where('title', 'like', '%' . $term . '%');
    }

    // Accessor for image full URL
    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    // inside Course model (add this method)
    public function students()
    {
        return $this->belongsToMany(\App\Models\User::class, 'course_student', 'course_id', 'student_id')
                    ->withTimestamps();
    }

    // existing properties...
    public function purchases()
    {
        return $this->hasMany(\App\Models\Purchase::class);
    }

    public function examDates() {
        return $this->hasMany(\App\Models\ExamDate::class);
    }

}
