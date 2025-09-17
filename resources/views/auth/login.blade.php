@extends('layouts.app')

<div class="d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="container" style="max-width: 370px;">
        <div class="card shadow w-100">
            <div class="card-body">
                <h2 class="text-center text-primary">SyKas</h2>
                <p class="mb-3">Sistem Pemasukkan & Pengeluaran Dana</p>
                <hr>

                {{-- TAMPILAN ERROR UMUM --}}
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('auth.login.submit') }}" method="POST">
                    @csrf

                    {{-- EMAIL --}}
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="cth. user@example.com"
                            value="{{ old('email') }}"
                            required
                            autofocus>
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- PASSWORD --}}
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="cth. password123"
                            required>
                        @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button class="btn btn-primary w-100" type="submit">Masuk</button>
                </form>


                {{-- 
                <div class="text-center mt-3 text-muted">
                    Belum punya akun? 
                    <a href="{{ route('auth.register') }}" class="text-primary text-decoration-none">Daftar</a>
                </div> --}}
            </div>
        </div>
    </div>
</div>