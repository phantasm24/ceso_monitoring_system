<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class DocumentFaculty extends Pivot
{
    use HasFactory;

    protected $table = 'document_faculty';

    protected $fillable = ['document_id', 'faculty_id', 'role', 'points'];
}