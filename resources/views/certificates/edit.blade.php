@extends('layouts.app')

@section('title', 'Guvohnomani tahrirlash')
@section('page-title', 'Guvohnomani tahrirlash — № ' . $certificate->certificate_number)

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('certificates.update', $certificate) }}">
                @csrf
                @method('PUT')
                @include('certificates._form')

                <div class="d-flex gap-2 justify-content-end mt-2">
                    <a href="{{ route('certificates.show', $certificate) }}" class="btn btn-ghost-secondary">
                        <i class="ti ti-arrow-left me-1"></i> Bekor qilish
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-device-floppy me-1"></i> Saqlash
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
