<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class EmployerProfile extends Model
{
    /** @use HasFactory<\Database\Factories\EmployerProfileFactory> */
    use HasFactory;

    protected $fillable = [
        'company_name',
        'website',
        'links',
        'location',
        'industry',
        'about',
    ];

    public function user(): MorphOne
{
    return $this->morphOne(User::class, 'profile');
}
}
