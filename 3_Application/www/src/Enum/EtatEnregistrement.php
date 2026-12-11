<?php

namespace App\Enum;

enum EtatEnregistrement: string
{
    case BROUILLON = 'brouillon';
    case EN_ATTENTE = 'en_attente';
    case VALIDE = 'valide';
    case REFUSE = 'refuse';
}
