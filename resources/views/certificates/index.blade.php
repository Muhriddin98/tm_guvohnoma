@extends('layouts.app')

@section('title', 'Guvohnomalar')
@section('page-title', 'Guvohnomalar')

@section('content')
    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('certificates.index') }}" class="d-flex gap-2 w-100">
                <div class="input-icon flex-grow-1">
                    <input type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Guvohnoma raqami yoki F.I.O bo'yicha qidirish">
                    <span class="input-icon-addon"><i class="ti ti-search"></i></span>
                </div>
                <button type="submit" class="btn btn-primary">Qidirish</button>
                <a href="{{ route('certificates.create') }}" class="btn btn-success ms-auto">
                    <i class="ti ti-plus me-1"></i> Yangi guvohnoma
                </a>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table card-table table-vcenter table-hover">
                <thead>
                    <tr>
                        <th>№</th>
                        <th>F.I.O</th>
                        <th>Toifa</th>
                        <th>Imtihon sanasi</th>
                        <th>Berilgan sana</th>
                        <th class="text-end">Amallar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($certificates as $certificate)
                        <tr>
                            <td class="fw-bold">{{ $certificate->certificate_number }}</td>
                            <td>{{ $certificate->full_name }}</td>
                            <td>{{ $certificate->categories }}</td>
                            <td>{{ $certificate->exam_date->format('d.m.Y') }}</td>
                            <td>{{ $certificate->issue_date->format('d.m.Y') }}</td>
                            <td class="text-end">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('certificates.show', $certificate) }}" class="btn btn-ghost-secondary px-3 py-2" title="Ko'rish">
                                        <i class="ti ti-eye fs-2"></i>
                                    </a>
                                    <a href="{{ route('certificates.download', $certificate) }}" target="_blank" class="btn btn-ghost-primary px-3 py-2" title="PDF blanka">
                                        <i class="ti ti-download fs-2"></i>
                                    </a>
                                    <a href="{{ route('certificates.edit', $certificate) }}" class="btn btn-ghost-secondary px-3 py-2" title="Tahrirlash">
                                        <i class="ti ti-edit fs-2"></i>
                                    </a>
                                    <button type="button" class="btn btn-ghost-danger px-3 py-2" title="O'chirish"
                                            data-bs-toggle="modal" data-bs-target="#deleteCertificateModal"
                                            data-action="{{ route('certificates.destroy', $certificate) }}"
                                            data-number="{{ $certificate->certificate_number }}"
                                            data-name="{{ $certificate->full_name }}">
                                        <i class="ti ti-trash fs-2"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">Ma'lumot topilmadi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($certificates->hasPages())
            <div class="card-footer d-flex justify-content-center">
                {{ $certificates->links() }}
            </div>
        @endif
    </div>

    @include('certificates._delete_modal', ['deleteCertificate' => null])
@endsection
