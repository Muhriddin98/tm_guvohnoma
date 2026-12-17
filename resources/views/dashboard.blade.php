@extends('layouts.app')

@section('title', 'Bosh sahifa')
@section('page-title', 'Bosh sahifa')

@section('content')
    <div class="row row-deck row-cards">
        <div class="col-sm-6 col-lg-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-md bg-primary text-white me-3">
                            <i class="ti ti-users"></i>
                        </div>
                        <div>
                            <div class="subheader">Foydalanuvchilar</div>
                            <div class="h1 mb-0">{{ $userCount }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-md bg-success text-white me-3">
                            <i class="ti ti-certificate"></i>
                        </div>
                        <div>
                            <div class="subheader">Guvohnomalar</div>
                            <div class="h1 mb-0">{{ $certificateCount }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Xush kelibsiz, {{ auth()->user()->name }}!</h3>
                    <p class="text-secondary mb-0">
                        Bu tizimda traktorchi-mashinist guvohnomalarini berish va blankalarni
                        chiqarish amalga oshiriladi. Yangi guvohnoma berish uchun chap menyudan
                        "Yangi guvohnoma" bo'limini tanlang.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
