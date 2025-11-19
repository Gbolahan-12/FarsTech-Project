<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseContent extends Model
{
    //
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'course_url',
        'user_id',
    ];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
  

}
