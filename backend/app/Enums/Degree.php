<?php

namespace App\Enums;

enum Degree: string
{
    case ASSOCIATE = 'associate';
    case BACHELOR = 'bachelor';
    case MASTER = 'master';
    case DOCTORATE = 'doctorate';
    case DIPLOMA = 'diploma';
    case MPHIL = 'mphil';
    case LICENTIATE = 'licentiate';
    case HABILITATION = 'habilitation';
}
