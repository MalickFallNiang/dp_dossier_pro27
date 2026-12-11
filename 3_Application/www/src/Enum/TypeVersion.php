<?php

namespace App\Enum;

enum TypeVersion: string
{
    case TEXTE_STRUCTURE = 'texte_structure';
    case AUDIO = 'audio';
    case BRAILLE_NUMERIQUE = 'braille_numerique';
    case RESUME_BRF = 'resume_brf';
}
