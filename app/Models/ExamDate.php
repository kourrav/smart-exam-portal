<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ExamDate extends Model
{
    protected $fillable = [
        'course_id', 'date', 'start_time', 'end_time', 'capacity', 'is_active'
    ];

    protected $casts = [
        'date' => 'date',
        'is_active' => 'boolean',
    ];

    public function course() { return $this->belongsTo(Course::class); }

    // public function registrations() { return $this->hasMany(ExamRegistration::class); }

    // public function remaining() {
    //     return $this->capacity - $this->registrations()->count();
    // }

    public function students()
    {
        return $this->belongsToMany(User::class, 'exam_registrations', 'exam_date_id', 'student_id')
                    ->withPivot('status')
                    ->withTimestamps();
    }


    public function registrations()
    {
        return $this->belongsToMany(User::class, 'exam_registrations', 'exam_date_id', 'student_id');
    }

    public function remaining()
    {
        return max(0, $this->capacity - $this->registrations()->count());
    }

}
