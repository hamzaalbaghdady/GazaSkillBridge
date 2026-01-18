<?php

namespace App\Models;

use App\Models\Education;
use App\Models\Language;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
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

    // User
    public function user(): MorphOne
    {
        return $this->morphOne(User::class, 'profile');
    }

    // Skills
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
    //Languages
    public function languages(): BelongsToMany
    {
        return $this->belongsToMany(
            Language::class,
            'job_seeker_languages',
            'job_seeker_profile_id',
            'language_id'
        )->withPivot('proficiency')
        ->withTimestamps();
    }

    // Education

    public function educations(): HasMany
    {
        return $this->hasMany(Education::class);
    }
}
