<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    //
    protected $fillable = [
    'course_id',
    'title',
    'duration',
    'level',
    'description',
    'due_date'
];
    // protected $casts = [
    //     'status' => 'boolean',
    //     'duration' => 'integer',
    // ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // A quiz has many questions
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    // A quiz has many submissions from users
    public function submissions()
    {
        return $this->hasMany(QuizSubmission::class);
    }
}
