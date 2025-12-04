@extends('layouts.app')

@section('content')
    <div class="container">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
   

 
    @if(session('error'))
        <div class="alert alert-danger d-flex align-items-center" role="alert">
            <i class="bi bi-x-circle-fill me-2" style="font-size:1.2rem;"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif
        <div class="row">
            @forelse ($stores as $store)
                <div class="col-md-3 my-2">
                    <a href="{{ route('stores.show', ['store'=>$store->id]) }}"
                            class="text-decoration-none">
                        <div class="card d-flex flex-column justify-content-center card-link-border px-2">
                            <img src="{{ asset('storage/'.$store->image) }}" class=" mt-2"
                                alt="{{"صورة متجر ".$store->name}}" height="200px">
                            <div class="card-body">
                                <h3>{{$store->name}}</h3>
                                <p class="card-text1">قميةالتوصيل {{$store->delivery_price}}ل.س</p>
                                <span class="rounded-pill bg-info-subtle p-2">{{$store->type}}</span>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <center>
                    لا يوجد متاجر حتى الآن
                </center>
            @endforelse

        </div>
    </div>
@endsection
