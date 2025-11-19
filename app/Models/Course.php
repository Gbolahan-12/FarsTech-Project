<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{

    use HasFactory;
    //
    protected $fillable = [
        'id',
        'title',
        'category_id',
        'selling_price',
        'cost_price',
        'description',
        'image',
    ];


    protected $casts = [
        'duration' => 'integer',
        'price' => 'float',
    ];


    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // public function users()
// {
//     return $this->belongsToMany(User::class);

    // }
    public function users()
    {
        return $this->belongsToMany(User::class, 'payments', 'course_id', 'user_id')
            ->withPivot(['status']);
    }
    public function courseContents()
    {
        return $this->hasMany(CourseContent::class);

    }

}
