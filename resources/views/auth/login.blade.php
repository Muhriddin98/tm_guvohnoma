@extends('layouts.auth')

@section('content')
    <div class="card card-md">
        <div class="card-body">
            <h2 class="card-title text-center mb-4">Tizimga kirish</h2>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <div class="fw-bold">Xatolik yuz berdi</div>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('login.authenticate') }}" autocomplete="off">
                @csrf

                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="admin@example.com" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-2">
                    <label class="form-label" for="password">Parol</label>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Parolingiz" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                    <label class="form-check-label" for="remember">Eslab qolish</label>
                </div>

                <div class="form-footer">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="ti ti-login me-2"></i> Tizimga kirish
                    </button>
                </div>
            </form>

            <p class="text-secondary text-center small mt-3 mb-0">
                Faqat tizim foydalanuvchilari uchun. Ro'yxatdan o'tish mavjud emas.
            </p>
        </div>
    </div>
@endsection
