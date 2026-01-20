@extends('layouts.guest')

@section('content')
    <h4 class="fw-bold text-center mb-4">Masuk Akun</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="remember_me" name="remember">
            <label class="form-check-label small text-muted" for="remember_me">
                Ingat Saya
            </label>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary fw-bold">Masuk Sekarang</button>
        </div>

        <div class="text-center mt-4">
            <p class="small text-muted">Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-bold">Daftar disini</a></p>
        </div>
    </form>
@endsection