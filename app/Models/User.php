<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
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
        'matric_number',
        'access',
        'status',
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
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // public function courses()
    // {
    //     return $this->hasMany(Course::class);
    // }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'payments', 'user_id', 'course_id')
            ->withPivot(['status'])
            ->wherePivot('status', 'approved');
    }

    public static function studentSearchQuery($filter = null)
{
    $query = self::select(
            'users.*',
            'profiles.image as profile_image',
            'profiles.first_name as first_name',
            'profiles.last_name as last_name',
            'payments.amount as payment_amount',
            'payments.status as payment_status',
            'courses.title as course_title'
        )
        ->leftJoin('profiles', 'users.id', '=', 'profiles.user_id')
        ->leftJoin('payments', 'users.id', '=', 'payments.user_id')
        ->leftJoin('courses', 'payments.course_id', '=', 'courses.id')
        ->where('users.access', 'student');

    if ($filter) {
        $query->where(function ($q) use ($filter) {
            $q->where('courses.title', 'like', '%' . $filter . '%')
              ->orWhere('profiles.first_name', 'like', '%' . $filter . '%')
              ->orWhere('profiles.last_name', 'like', '%' . $filter . '%')
              ->orWhere('users.name', 'like', '%'. $filter . '%');
        });
    }

    return $query->latest('users.created_at');
}



}
