@extends('layouts.app')

@section('content')
    <div class="container d-flex flex-column justify-content-center p-4">
    {{-- رسائل النجاح --}}
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2" style="font-size:1.2rem;"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    {{-- رسائل الخطأ --}}
    @if(session('error'))
        <div class="alert alert-danger d-flex align-items-center" role="alert">
            <i class="bi bi-x-circle-fill me-2" style="font-size:1.2rem;"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif
        <h1 class="text-center my-4">إنشاء متجر</h1>

        <form method="POST" action="{{ route('stores.store') }}" enctype="multipart/form-data" class="my-4">
            @csrf

            <div class="row mb-3">
                <label for="name" class="col-md-3 col-form-label text-md-start">الاسم</label>

                <div class="col-md-6">
                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                        name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <label for="image" class="col-md-3 col-form-label text-md-start">الصورة</label>

                <div class="col-md-6">
                    <input id="image" type="file" class="form-control @error('image') border-danger @enderror"
                        name="image" required>

                    @error('image')
                        <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <label for="delivery_price" class="col-md-3 col-form-label text-md-start">سعر التوصيل</label>

                <div class="col-md-6">
                    <input id="delivery_price" type="number"
                        class="form-control @error('delivery_price') is-invalid @enderror"
                        name="delivery_price" value="{{ old('delivery_price') }}" required>

                    @error('delivery_price')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <label for="delivery_price" class="col-md-3 col-form-label text-md-start">نوع المتجر</label>

                <div class="col-md-6">
                    <select class="form-select" name="type">
                        <option value="store" {{ (old('type') == 'store' || !old('type')) ? 'selected': '' }}>متجر</option>
                        <option value="restaurant" {{ (old('type') == 'restaurant') ? 'selected': '' }}>مطعم</option>
                        <option value="cafe" {{ (old('type') == 'cafe') ? 'selected': '' }}>مقهى</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <label for="popular" class="col-md-3 col-form-label text-md-start"></label>
                <div class="col-md-6 offset-md-3 text-end">
                    <div class="form-check d-inline-block">
                        <input class="form-check-input float-end ms-2" type="checkbox" name="popular" value="1" id="popular" {{ old('popular') == 1 ? 'checked' : '' }} >
                        <label class="form-check-label " for="popular">رائج</label>
                    </div>
                </div>
            </div>

            <div class="row mb-0">
                <div class="col-md-12 offset-md-4 text-center d-flex justify-content-center gap-3">
                    <button type="submit" class="btn btn-primary px-5">
                        إضافة
                    </button>

                    <a href="{{ route('stores.index') }}" class="btn btn-info">إلغاء</a>
                </div>
            </div>
        </form>
    </div>
@endsection
