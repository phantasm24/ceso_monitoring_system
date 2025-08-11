<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    use HasFactory;

    protected $fillable = ['first_name', 'middle_name', 'last_name', 'faculty_id', 'phone_number', 'department', 'college', 'age', 'sex', 'service_years', 'academic_rank'];

    public function user()
    {
        return $this->hasOne(FacultyUser::class, 'faculty_id', 'id');
    }

    public function documents()
    {
        return $this->hasMany(Document::class, 'faculty_id');
    }

    public function groupDocuments()
    {
        return $this->belongsToMany(Document::class, 'document_faculty', 'faculty_id', 'document_id')
            ->withPivot('role')
            ->withTimestamps();
    }
}
