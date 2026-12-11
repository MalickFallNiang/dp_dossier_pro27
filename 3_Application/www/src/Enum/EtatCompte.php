<?php

namespace App\Enum;

enum EtatCompte: string
{
    case EN_ATTENTE = 'en_attente';
    case ACTIF = 'actif';
    case DESACTIVE = 'desactive';
}
