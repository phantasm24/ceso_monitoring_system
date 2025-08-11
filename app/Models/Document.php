<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'faculty_id',
        'term_id',
        'service_type',
        'submission_type',
        'title',
        'clients',
        'date',
        'role',
        'college_submitted',
        'student',
        'points',
        'sdgs',
        'proposal',
        'order',
        'special_order',
        'invitation_letter',
        'attendance_monitoring',
        'certificate_attendance',
        'training_evaluation',
        'client_satisfaction',
        'impact_assessment',
        'needs_assessment',
        'status',
        'comments',
    ];

    protected $casts = [
        'sdgs' => 'array',
        'proposal' => 'array',
        'order' => 'array',
        'special_order' => 'array',
        'invitation_letter' => 'array',
        'attendance_monitoring' => 'array',
        'certificate_attendance' => 'array',
        'training_evaluation' => 'array',
        'client_satisfaction' => 'array',
        'impact_assessment' => 'array',
        'needs_assessment' => 'array',
    ];

    /**
     * Leader or submitter of the document.
     */
    public function submitter()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id');
    }

    /**
     * Group members who are part of the document.
     */
    public function faculties()
    {
        return $this->belongsToMany(Faculty::class, 'document_faculty', 'document_id', 'faculty_id')
                    ->withPivot(['role', 'points'])
                    ->withTimestamps();
    }

    public function term()
    {
        return $this->belongsTo(Term::class);
    }
}
