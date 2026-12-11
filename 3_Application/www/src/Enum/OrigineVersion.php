<?php

namespace App\Enum;

enum OrigineVersion: string
{
    case IMPORT = 'import';
    case SYNTHESE_VOCALE = 'synthese_vocale';
    case DONNEUR_DE_VOIX = 'donneur_de_voix';
}
