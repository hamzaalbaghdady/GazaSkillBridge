<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Language extends Model
{
    protected $fillable = [
        'name',
    ];

    public function profiles(): BelongsToMany
    {
        return $this->belongsToMany(
            JobSeekerProfile::class,
            'job_seeker_languages',
            'language_id',
            'job_seeker_profile_id'
        )->withPivot('proficiency')
        ->withTimestamps();
    }
}
