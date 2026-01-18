<?php

namespace App\Models;

use App\Enums\Degree;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Education extends Pivot
{
    protected $fillable = [
        'institution',
        'degree',
        'field_of_study',
        'start_date',
        'end_date',
        'grade',
        'status',
        'description',
        'certificate_url',
        'script_url',
    ];

    protected $casts = [
        'degree' => Degree::class,
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(JobSeekerProfile::class, 'job_seeker_profile_id');
    }
}
