<?php

declare(strict_types=1);

namespace App\Enums;

enum Role: string
{
    use EnumToArrayTrait;
    case Administrator = 'admin';
    case Member = 'member';

    public static function labels(): false|string
    {
        return json_encode(self::cases());
    }
}
