<?php

namespace App\Models;

use App\Models\JobSeekerProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Skill extends Model
{
    protected $fillable = [
        'name',
    ];

    public function profiles(): BelongsToMany
    {
        return $this->belongsToMany(
            JobSeekerProfile::class,
            'job_seeker_skills',
            'skill_id',
            'job_seeker_profile_id'
        )
        ->withPivot('proficiency')
        ->withTimestamps();
    }
}
