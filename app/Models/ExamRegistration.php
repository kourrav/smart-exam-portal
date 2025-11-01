<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ExamRegistration extends Model
{
    protected $fillable = ['exam_date_id','student_id','status'];

    public function examDate() { return $this->belongsTo(ExamDate::class); }
    public function student() { return $this->belongsTo(\App\Models\User::class, 'student_id'); }
}
