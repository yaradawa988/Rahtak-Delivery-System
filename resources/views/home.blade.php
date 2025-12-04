@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('custom-css/home.css') }}">
@endpush

@section('content')
<div class="container">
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
    <center>
        <img src="{{ asset('img/logo-en.png') }}" alt="logo" width="200px" height="200px" />
        <h2 class="h4">تابع طلبك لحظة بلحظة</h2>
    </center>

    <div class="container px-1 px-md-4 mx-auto">
        <div class="row d-flex justify-content-center">
            <div class="col-md-6">
                <div class="card text-primary">
                    <div class="row d-flex justify-content-between px-3 top">
                        <div class="d-flex">
                            <h5 class="fw-bold">معرفة موقع طلبك الحالي</h5>
                        </div>
                        <div class="d-flex flex-column text-sm-right">
                            <p class="mb-0">الوقت المتوقع لوصول الطلب <span>ساعة واحدة</span></p>
                            <p>رقم السائق <span class="fw-bold">0985148258</span></p>
                        </div>
                    </div>
                    
                    <div class="row d-flex justify-content-center">
                        <div class="col-12">
                            <ul id="progressbar" class="text-center">
                                <li class="active step0">
                                    <div class="row justify-content-between top">
                                        <div class="row d-flex icon-content">
                                        <img class="icon" src="https://static.thenounproject.com/png/1588606-512.png" alt="الطلب قيد العمل">

                                            <div class="d-flex flex-column">
                                                <p class="font-weight-bold">الطلب<br>قيد العمل</p>
                                            </div>
                                </li>
                                <li class="active step0">
                                    <div class="row d-flex icon-content">
                                    <img class="icon" src="https://static.thenounproject.com/png/2030977-512.png" alt="الطلب تم الشحن">

                                        <div class="d-flex flex-column">
                                            <p class="font-weight-bold">الطلب<br>تم الشحن</p>
                                        </div>
                                </li>
                                <li class="active step0">
                                    <div class="row d-flex icon-content">
                                    <img class="icon" src="https://static.thenounproject.com/png/4934446-512.png" alt="الطلب في الطريق">

                                        <div class="d-flex flex-column">
                                            <p class="font-weight-bold">الطلب<br>في الطريق</p>
                                        </div>
                                </li>
                                <li class="step0">
                                    <div class="row d-flex icon-content">
                                    <img class="icon" src="https://static.thenounproject.com/png/4849084-512.png" alt="الطلب تم التوصيل">
                                        <div class="d-flex flex-column">
                                            <p class="font-weight-bold">الطلب<br>تم التوصيل</p>
                                        </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
