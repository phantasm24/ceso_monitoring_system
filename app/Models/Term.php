<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Term extends Model
{
    use HasFactory;

    protected $fillable = [
        'term_name', 'start_month', 'end_month', 'start_year', 'end_year'
    ];

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
