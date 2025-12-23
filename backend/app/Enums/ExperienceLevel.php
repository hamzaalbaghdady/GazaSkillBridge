<?php

namespace App\Enums;

enum ExperienceLevel: string
{
    case Intern = 'intern';
    case Junior = 'junior';
    case MidLevel = 'mid_level';
    case Senior = 'senior';
    case Lead = 'lead';
    case Expert = 'expert';
    case Executive = 'executive';
}