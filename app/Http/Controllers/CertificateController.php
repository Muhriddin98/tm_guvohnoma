<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Services\CertificateNumber;
use App\Services\CertificatePdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $certificates = Certificate::query()
            ->when($search, function ($query) use ($search) {
                $query->where('certificate_number', 'like', '%'.$search.'%')
                    ->orWhere('full_name', 'like', '%'.$search.'%');
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('certificates.index', compact('certificates', 'search'));
    }

    public function create()
    {
        return view('certificates.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateCertificate($request);

        $certificate = DB::transaction(function () use ($validated) {
            return Certificate::create($validated + [
                'certificate_number' => CertificateNumber::generate(),
            ]);
        });

        CertificatePdfService::generate($certificate);

        return redirect()
            ->route('certificates.show', $certificate)
            ->with('success', 'Guvohnoma saqlandi va blanka tayyorlandi.');
    }

    public function show(Certificate $certificate)
    {
        return view('certificates.show', compact('certificate'));
    }

    public function edit(Certificate $certificate)
    {
        return view('certificates.edit', compact('certificate'));
    }

    public function update(Request $request, Certificate $certificate)
    {
        $validated = $this->validateCertificate($request);

        $certificate->update($validated);

        CertificatePdfService::deletePdf($certificate);
        $certificate->pdf_path = null;
        $certificate->save();

        CertificatePdfService::generate($certificate);

        return redirect()
            ->route('certificates.show', $certificate)
            ->with('success', 'Guvohnoma yangilandi va blanka qayta tayyorlandi.');
    }

    public function destroy(Certificate $certificate)
    {
        CertificatePdfService::deletePdf($certificate);
        $certificate->delete();

        return redirect()
            ->route('certificates.index')
            ->with('success', 'Guvohnoma o\'chirildi.');
    }

    public function download(Certificate $certificate)
    {
        $path = CertificatePdfService::ensurePdf($certificate);

        return response()->file(Storage::disk('public')->path($path));
    }

    public function qrCode(Certificate $certificate, string $number)
    {
        if (! hash_equals($certificate->certificate_number, $number)) {
            abort(404, 'Guvohnoma topilmadi.');
        }

        $path = CertificatePdfService::ensurePdf($certificate);

        return response()->file(Storage::disk('public')->path($path));
    }

    private function validateCertificate(Request $request): array
    {
        return $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'training_hours' => ['required', 'integer', 'min:1'],
            'categories' => ['required', 'string', 'max:50'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'exam_date' => ['required', 'date'],
            'meeting_number' => ['required', 'string', 'max:50'],
            'grade_yhhq' => ['required', 'integer', 'in:3,4,5'],
            'grade_theory_practice' => ['required', 'integer', 'in:3,4,5'],
            'grade_machine_control' => ['required', 'integer', 'in:3,4,5'],
            'issue_date' => ['required', 'date'],
            'commission_head_name' => ['required', 'string', 'max:255'],
        ]);
    }
}
