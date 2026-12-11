<?php

namespace App\Enum;

enum StatutLivre: string
{
    case NON_PUBLIE = 'non_publie';
    case PUBLIE = 'publie';
    case ARCHIVE = 'archive';
}
