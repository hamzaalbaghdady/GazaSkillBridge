<?php

namespace App\Enums;

enum Proficiency: string
{
    case Beginner = 'beginner';
    case Intermediate = 'intermediate';
    case Advanced = 'advanced';
    case Professional = 'professional';
}
