<?php

namespace App\Services;

use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class CertificatePdfService
{
    public static function generate(Certificate $certificate): string
    {
        $path = 'certificates/'.$certificate->id.'_'.$certificate->certificate_number.'.pdf';

        $pdf = Pdf::loadView('certificates.pdf', ['certificate' => $certificate])
            ->setPaper('a4', 'landscape');

        Storage::disk('public')->put($path, $pdf->output());

        $certificate->pdf_path = $path;
        $certificate->save();

        return $path;
    }

    public static function ensurePdf(Certificate $certificate): string
    {
        if ($certificate->pdf_path && Storage::disk('public')->exists($certificate->pdf_path)) {
            return $certificate->pdf_path;
        }

        return self::generate($certificate);
    }

    public static function deletePdf(Certificate $certificate): void
    {
        if ($certificate->pdf_path && Storage::disk('public')->exists($certificate->pdf_path)) {
            Storage::disk('public')->delete($certificate->pdf_path);
        }
    }
}
