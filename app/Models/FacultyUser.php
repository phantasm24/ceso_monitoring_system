<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class FacultyUser extends Authenticatable
{
    use HasFactory;

    protected $fillable = ['faculty_id', 'username', 'email', 'password', 'first_login', 'is_active'];

    protected $hidden = ['password'];

    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id');
    }

    public function username()
    {
        return 'username';
    }
}
