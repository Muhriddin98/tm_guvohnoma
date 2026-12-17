<?php

namespace App\Services;

use App\Models\Certificate;

class CertificateNumber
{
    public static function generate(): string
    {
        $last = Certificate::max('certificate_number');
        $next = $last ? ((int) $last + 1) : 1;

        return str_pad((string) $next, 6, '0', STR_PAD_LEFT);
    }
}
