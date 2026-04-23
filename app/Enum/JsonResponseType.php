<?php

namespace App\Enum;

enum JsonResponseType: string
{
    case SEARCH_COMPLETED = 'search_completed';

    public function caption(): string
    {
        return match ($this) {
            self::SEARCH_COMPLETED => 'Поиск завершен',
        };
    }
}
