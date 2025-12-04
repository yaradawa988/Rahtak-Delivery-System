@extends('layouts.app')

@section('content')
<div class="container">

    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2" style="font-size:1.2rem;"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

   
    @if(session('error'))
        <div class="alert alert-danger d-flex align-items-center" role="alert">
            <i class="bi bi-x-circle-fill me-2" style="font-size:1.2rem;"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif
    <h2 class="mb-4">تفاصيل الطلب رقم #{{ $order->id }}</h2>

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between">
            <span>الطلب رقم #{{ $order->id }}</span>
            <span class="badge 
                @if($order->status=='pending') bg-warning
                @elseif($order->status=='in_progress') bg-primary
                @elseif($order->status=='on_the_way') bg-info
                @elseif($order->status=='delivered') bg-success
                @elseif($order->status=='cancelled') bg-danger
                @endif">
                @if($order->status=='pending') قيد الانتظار
                @elseif($order->status=='in_progress') قيد التنفيذ
                @elseif($order->status=='on_the_way') في الطريق
                @elseif($order->status=='delivered') تم التوصيل
                @elseif($order->status=='cancelled') ملغى
                @endif
            </span>
        </div>
        <div class="card-body">
            <p><strong>المستخدم:</strong> {{ $order->user->name }}</p>
            <p><strong>المجموع الجزئي:</strong> ${{ $order->subtotal }}</p>
            <p><strong>الخصم:</strong> ${{ $order->discount }}</p>
            <p><strong>رسوم التوصيل:</strong> ${{ $order->delivery_price }}</p>
            <p><strong>الإجمالي:</strong> ${{ $order->total }}</p>

            <p><strong>المنتجات:</strong></p>
            <ul>
                @foreach($order->items as $item)
                    <li>{{ $item->product->name }} × {{ $item->quantity }} (${{ $item->price }})</li>
                @endforeach
            </ul>
        </div>
        <div class="card-footer">
            <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">العودة إلى الطلبات</a>
        </div>
    </div>
</div>
@endsection
