@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex flex-column justify-content-center p-4">
        <h1 class="text-center my-4">تسجيل الدخول</h1>

        <form method="POST" action="{{ route('login') }}" class="my-4">
            @csrf

            <div class="row mb-3">
                <label for="email" class="col-md-3 col-form-label text-md-start"> البريد الالكتروني </label>

                <div class="col-md-6">
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <label for="password" class="col-md-3 col-form-label text-md-start"> كلمة المرور </label>

                <div class="col-md-6">
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="row mb-0">
                <div class="col-md-12 offset-md-4 text-center">
                    <button type="submit" class="btn btn-primary">
                        تسجيل الدخول
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
