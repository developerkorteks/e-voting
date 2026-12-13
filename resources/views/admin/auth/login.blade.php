@extends('admin.layouts.auth')

@section('title', 'Login Admin - E-Voting')

@section('content')
    <div class="row vh-100 d-flex justify-content-center">
        <div class="col-12 align-self-center">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-4 mx-auto">
                        <div class="card">
                            <div class="card-body p-0 auth-header-box">
                                <div class="text-center p-3">
                                    <a href="{{ route('home') }}" class="logo logo-admin">
                                        <img src="{{ asset('landing/images/evote/logo.svg') }}" height="40" alt="E-Vote Logo" class="auth-logo">
                                    </a>
                                    <h4 class="mt-3 mb-1 fw-semibold text-white font-18">Panel Admin E-Voting</h4>
                                    <p class="text-muted mb-0">Masuk untuk mengelola pemilihan KPUM.</p>
                                </div>
                            </div>
                            <div class="card-body pt-0">
                                @if(session('error'))
                                    <div class="alert alert-danger mt-3 mb-0">{{ session('error') }}</div>
                                @endif
                                @if(session('success'))
                                    <div class="alert alert-success mt-3 mb-0">{{ session('success') }}</div>
                                @endif

                                <form class="my-4" action="{{ route('admin.login.post') }}" method="POST">
                                    @csrf

                                    <div class="form-group mb-2">
                                        <label class="form-label" for="email">Email</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="admin@evoting.test" required autofocus>
                                        @error('email')
                                            <div class="alert alert-danger mt-2 mb-0">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label class="form-label" for="password">Password</label>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" id="password" placeholder="Masukkan password" required>
                                        @error('password')
                                            <div class="alert alert-danger mt-2 mb-0">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group row mt-3">
                                        <div class="col-sm-12">
                                            <div class="form-check form-switch form-switch-success">
                                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                                <label class="form-check-label" for="remember">Ingat saya</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group mb-0 row">
                                        <div class="col-12">
                                            <div class="d-grid mt-3">
                                                <button class="btn btn-primary" type="submit">
                                                    Masuk Dashboard <i class="fas fa-sign-in-alt ms-1"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="text-center text-muted">
                                    <a href="{{ route('home') }}" class="text-primary ms-2">Kembali ke Halaman Pemilih</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
