<?php

namespace App\Enums;

enum Role: string
{
    case Employer = 'employer';
    case JobSeeker = 'job_seeker';
    case Admin = 'admin';
}