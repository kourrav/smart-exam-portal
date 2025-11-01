<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Purchase extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_no',
        'user_id',
        'course_id',
        'amount',
        'currency',
        'payment_method',
        'payment_id',
        'status',
        'payment_meta',
        'paid_at',
    ];

    protected $casts = [
        'payment_meta' => 'array',
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function course()
    {
        return $this->belongsTo(\App\Models\Course::class);
    }
}
