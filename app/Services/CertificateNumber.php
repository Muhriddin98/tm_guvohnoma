<?php

namespace App\Services;

use App\Models\Certificate;

class CertificateNumber
{
    public const START_NUMBER = 209;

    public static function generate(): string
    {
        $last = Certificate::max('certificate_number');
        $next = max(((int) $last) + 1, self::START_NUMBER);

        return str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }
}
