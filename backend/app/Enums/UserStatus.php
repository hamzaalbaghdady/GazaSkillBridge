<?php

namespace App\Enums;

enum Role: string
{
    case Active = 'active';
    case Suspended = 'suspended';
    case Banned = 'banned';
}