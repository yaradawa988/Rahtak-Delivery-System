@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h1 class="mb-4 text-center fw-bold">لوحة تحكم السائق</h1>

   
    @if(session('success'))
        <div class="toast align-items-center text-bg-success border-0 show mb-3" role="alert">
            <div class="d-flex">
                <div class="toast-body">✅ {{ session('success') }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="toast align-items-center text-bg-danger border-0 show mb-3" role="alert">
            <div class="d-flex">
                <div class="toast-body">⚠️ {{ session('error') }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    @endif
    <div class="mb-4"> <h4 class="mb-3"><i class="bi bi-bell-fill text-primary me-2"></i>الإشعارات</h4> <ul class="list-group shadow-sm rounded"> @forelse(($orders ?? []) as $order) <li class="list-group-item d-flex justify-content-between align-items-center"> الطلب رقم <strong>#{{ $order->id }}</strong> من <span class="fw-bold">{{ $order->user->name ?? 'مستخدم غير معروف' }}</span> <span class="badge rounded-pill @if($order->status == 'pending') bg-warning text-dark @elseif($order->status == 'in_progress') bg-info @elseif($order->status == 'on_the_way') bg-primary @elseif($order->status == 'delivered') bg-success @else bg-danger @endif"> {{ __($order->status) }} </span> </li> @empty <li class="list-group-item text-center">لا توجد طلبات مسندة بعد.</li> @endforelse </ul> </div>

    @forelse($orders as $order)
        @php
            $colors = match($order->status) {
                'pending'     => ['#fff9e6', '#ffe8a1'],
                'in_progress' => ['#e6f0ff', '#cfe2ff'],
                'on_the_way'  => ['#f9e6ff', '#e0b3ff'],
                'delivered'   => ['#e6ffe6', '#b3ffb3'],
                'cancelled'   => ['#ffe6e6', '#ffb3b3'],
                default       => ['#f2f2f2', '#d9d9d9'],
            };
        @endphp

        <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, {{ $colors[0] }}, {{ $colors[1] }}); border-radius: 15px;">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-receipt me-2"></i> الطلب رقم #{{ $order->id }}</span>
                <span class="badge bg-light text-dark shadow-sm">{{ ucfirst($order->status) }}</span>
            </div>

            <div class="card-body">
                <div class="row">
                   
                    <div class="col-md-8">
                        <p><strong>المستخدم:</strong> {{ $order->user->name }}</p>
                        <p><strong>العنوان:</strong> {{ $order->address }}</p>
                        <p><strong>المجموع الجزئي:</strong> ل.س{{ $order->subtotal }}</p>
                        <p><strong>رسوم التوصيل:</strong> ل.س{{ $order->delivery_price }}</p>
                        <p><strong>الخصم:</strong> ل.س{{ $order->discount }}</p>
                        <p><strong>الإجمالي:</strong> ل.س{{ $order->total }}</p>

                        <div class="mt-3">
                            <h6>📦 المنتجات:</h6>
                            <ul class="list-group list-group-flush">
                                @foreach($order->items as $item)
                                    <li class="list-group-item p-2">{{ $item->product->name }} × {{ $item->quantity }} (ل.س{{ $item->price }})</li>
                                @endforeach
                            </ul>
                        </div>

                   
                        @if(auth()->user()->role == 'driver' && in_array($order->status,['in_progress','on_the_way']))
                            <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST" class="mt-3 d-flex gap-2">
                                @csrf
                                <select name="status" class="form-select w-auto">
                                    <option value="">-- تحديث الحالة --</option>
                                    <option value="on_the_way" @selected($order->status=='on_the_way')>في الطريق</option>
                                    <option value="delivered" @selected($order->status=='delivered')>تم التوصيل</option>
                                </select>
                                <button class="btn btn-primary">تحديث حالة الطلب</button>
                            </form>
                        @endif
                    </div>

                
                    <div class="col-md-4">
                        <div id="map-{{ $order->id }}" style="width: 100%; height: 200px; border-radius: 10px; border: 1px solid #ddd;"></div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <p class="text-center">لا توجد طلبات مسندة بعد.</p>
    @endforelse
</div>

<style>
    .card-body ul {
        padding-left: 0;
        margin-bottom: 0;
    }
    .card-body ul li {
        font-size: 0.9rem;
        margin-bottom: 3px;
    }
    .card {
        transition: all 0.3s ease-in-out;
    }
    .card:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow: 0 8px 18px rgba(0,0,0,0.1);
    }
    .toast {
        max-width: 400px;
    }
</style>

<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}"></script>
<script>
    function initMaps() {
        @foreach($orders as $order)
            const loc{{ $order->id }} = { lat: {{ $order->latitude }}, lng: {{ $order->longitude }} };
            const map{{ $order->id }} = new google.maps.Map(document.getElementById('map-{{ $order->id }}'), {
                zoom: 14,
                center: loc{{ $order->id }}
            });
            new google.maps.Marker({ position: loc{{ $order->id }}, map: map{{ $order->id }} });
        @endforeach
    }
    window.onload = initMaps;
</script>
@endsection
