@extends('layouts.app')

@section('content')
    <div class="container">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        {{-- رسائل النجاح --}}
  

    {{-- رسائل الخطأ --}}
    @if(session('error'))
        <div class="alert alert-danger d-flex align-items-center" role="alert">
            <i class="bi bi-x-circle-fill me-2" style="font-size:1.2rem;"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif
        <div class="d-flex justify-content-between my-3">
            <a href="{{ route('stores.create') }}" class="btn bg-primary-subtle">أضف متجراً جديداً</a>
            <a href="{{ route('stores.index') }}" class="btn bg-danger-subtle">رجوع</a>
        </div>
        <div class="row">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col" class="align-middle text-center">#</th>
                        <th scope="col" class="align-middle text-center">الاسم</th>
                        <th scope="col" class="align-middle text-center">الصورة</th>
                        <th scope="col" class="align-middle text-center">سعر التوصيل</th>
                        <th scope="col" class="align-middle text-center">النوع</th>
                        <th scope="col" class="align-middle text-center">رائج</th>
                        <th scope="col" class="align-middle text-center">--</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stores as $store)
                        <tr>
                            <th scope="row" class="align-middle text-center">{{ $store->id }}</th>
                            <td class="align-middle text-center">{{ $store->name }}</td>
                            <td class="align-middle text-center">
                                <img src="{{ asset('storage/' . $store->image) }}" alt="صورة المتجر"
                                    class="img-thumbnail rounded" style="max-width: 80px; max-height: auto;">
                            </td>
                            <td class="align-middle text-center">{{ $store->delivery_price }} ل.س</td>
                            <td class="align-middle text-center">
                                @switch($store->type)
                                    @case('store')
                                        متجر
                                    @break

                                    @case('restaurant')
                                        مطعم
                                    @break

                                    @case('cafe')
                                        مقهى
                                    @break

                                    @default
                                        متجر
                                @endswitch
                            </td>
                            <td class="align-middle text-center">{{ $store->popular ? 'رائج' : 'غير رائج' }}</td>
                            <td class="align-middle text-center">
                                <a href="{{ route('stores.show', ['store'=>$store->id]) }}" class="btn btn-info btn-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
                                        <path
                                            d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM8 13c-2.5 0-4.667-1.5-6-4 1.333-2.5 3.5-4 6-4s4.667 1.5 6 4c-1.333 2.5-3.5 4-6 4z" />
                                        <path
                                            d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM8 9a1 1 0 1 1 0-2 1 1 0 0 1 0 2z" />
                                    </svg>
                                </a>
                                <a href="{{ route('stores.edit', ['store'=>$store->id]) }}"
                                    class="btn btn-primary btn-sm mx-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                                        <path
                                            d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325" />
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('stores.destroy', $store->id) }}" style="display: inline-block;"
                                    onsubmit="return confirm('هل أنت متأكد أنك تريد حذف هذا المتجر؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                                            <path
                                                d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5" />
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">لا يوجد متاجر حتى الآن</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="d-flex justify-content-center mt-4">
                    {{ $stores->links() }}
                </div>
            </div>
        </div>
    @endsection
