<?php

declare(strict_types=1);

namespace App\Enums;

enum ArticleSort: string
{
    case Latest = 'date';
    case Popular = 'views';
}
