<?php

namespace App\Models;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class JobSeekerProfile extends Model
{
    /** @use HasFactory<\Database\Factories\JobSeekerProfileFactory> */
    use HasFactory;

    protected $fillable = [
        'experience_level',
        'title',
        'resume_url',
        'bio',
    ];

    public function user(): MorphOne
    {
        return $this->morphOne(User::class, 'profile');
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(
            Skill::class,
            'job_seeker_skills',
            'job_seeker_profile_id',
            'skill_id'
        )
        ->withPivot('proficiency')
        ->withTimestamps();
    }
}
