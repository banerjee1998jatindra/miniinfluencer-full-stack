<?php

namespace App\Support;

class UsernameNormalizer
{
    public static function normalize(string $username): string
    {
        return strtolower(trim(ltrim($username, '@')));
    }
}
