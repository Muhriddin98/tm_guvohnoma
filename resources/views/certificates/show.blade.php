@extends('layouts.app')
@php use App\Models\Certificate; @endphp

@section('title', 'Guvohnoma № ' . $certificate->certificate_number)
@section('page-title', 'Guvohnoma — № ' . $certificate->certificate_number)

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="d-flex flex-wrap gap-2 ms-auto">
                <a href="{{ route('certificates.index') }}" class="btn btn-ghost-secondary">
                    <i class="ti ti-arrow-left me-1"></i> Ro'yxatga qaytish
                </a>
                <a href="{{ route('certificates.download', $certificate) }}" target="_blank" class="btn btn-success">
                    <i class="ti ti-download me-1"></i> PDF blanka
                </a>
                <a href="{{ route('certificates.edit', $certificate) }}" class="btn btn-primary">
                    <i class="ti ti-edit me-1"></i> Tahrirlash
                </a>
                <form method="POST" action="{{ route('certificates.destroy', $certificate) }}"
                      onsubmit="return confirm('Ushbu guvohnoma o'chirilsinmi?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="ti ti-trash me-1"></i> O'chirish
                    </button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-4 text-secondary">Guvohnoma raqami</dt>
                <dd class="col-sm-8 fw-bold">{{ $certificate->certificate_number }}</dd>

                <dt class="col-sm-4 text-secondary">F.I.O</dt>
                <dd class="col-sm-8">{{ $certificate->full_name }}</dd>

                <dt class="col-sm-4 text-secondary">O'quv soati</dt>
                <dd class="col-sm-8">{{ $certificate->training_hours }} soat</dd>

                <dt class="col-sm-4 text-secondary">Toifa</dt>
                <dd class="col-sm-8">{{ $certificate->categories }}</dd>

                <dt class="col-sm-4 text-secondary">O'quv davri</dt>
                <dd class="col-sm-8">{{ $certificate->start_date->format('d.m.Y') }} — {{ $certificate->end_date->format('d.m.Y') }}</dd>

                <dt class="col-sm-4 text-secondary">Imtihon sanasi</dt>
                <dd class="col-sm-8">{{ $certificate->exam_date->format('d.m.Y') }}</dd>

                <dt class="col-sm-4 text-secondary">Majlis qarori raqami</dt>
                <dd class="col-sm-8">{{ $certificate->meeting_number }}</dd>

                <dt class="col-sm-4 text-secondary">YHHQ bo'yicha baho</dt>
                <dd class="col-sm-8">{{ $certificate->grade_yhhq }} ({{ Certificate::gradeName($certificate->grade_yhhq) }})</dd>

                <dt class="col-sm-4 text-secondary">Nazariy amaliyot bahosi</dt>
                <dd class="col-sm-8">{{ $certificate->grade_theory_practice }} ({{ Certificate::gradeName($certificate->grade_theory_practice) }})</dd>

                <dt class="col-sm-4 text-secondary">Texnikani boshqarish bahosi</dt>
                <dd class="col-sm-8">{{ $certificate->grade_machine_control }} ({{ Certificate::gradeName($certificate->grade_machine_control) }})</dd>

                <dt class="col-sm-4 text-secondary">Hujjat berilgan sana</dt>
                <dd class="col-sm-8">{{ $certificate->issue_date->format('d.m.Y') }}</dd>

                <dt class="col-sm-4 text-secondary">Komissiya rahbari F.I.O</dt>
                <dd class="col-sm-8">{{ $certificate->commission_head_name }}</dd>

                <dt class="col-sm-4 text-secondary">Tizimga kiritilgan</dt>
                <dd class="col-sm-8">{{ $certificate->created_at->format('d.m.Y H:i') }}</dd>
            </dl>
        </div>
    </div>
@endsection
