<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    //
    protected $fillable = [
        'course_id',
        'course_title',
        'amount',
        'ref',
        'class_type',
        'status',
        'paid_at',
        'user_id',
        
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function course(){
        return $this->belongsTo(Course::class, 'course_id');
    }
}
