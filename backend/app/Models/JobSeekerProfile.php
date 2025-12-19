<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class JobSeekerProfile extends Model
{
    /** @use HasFactory<\Database\Factories\JobSeekerProfileFactory> */
    use HasFactory;

    protected $fillable = [
        'experience_level',
        'title',
        'resume',
        'location',
        'bio',
    ];

    public function user(): MorphOne
{
    return $this->morphOne(User::class, 'profile');
}
}
