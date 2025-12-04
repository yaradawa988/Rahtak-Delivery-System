@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-center">إدارة الطلبات</h2>

    <div class="d-flex flex-column gap-4">
        @forelse($orders as $order)
        @php
            $colors = match($order->status) {
                'pending'     => ['#fff9e6', '#ffe8a1'],
                'in_progress' => ['#e6f0ff', '#cce0ff'],
                'on_the_way'  => ['#f9e6ff', '#e0ccff'],
                'delivered'   => ['#e6fff2', '#b3ffd9'],
                'cancelled'   => ['#ffe6e6', '#ffb3b3'],
                default       => ['#f5f5f5', '#e0e0e0'],
            };
            $statusText = match($order->status) {
                'pending'     => 'طلبك قيد الانتظار',
                'in_progress' => 'طلبك قيد التنفيذ',
                'on_the_way'  => 'طلبك في الطريق',
                'delivered'   => 'تم توصيل طلبك بنجاح',
                'cancelled'   => 'تم إلغاء الطلب',
                default       => 'حالة غير معروفة',
            };
        @endphp

        <div class="card shadow-sm border-0 p-3" 
             style="background: linear-gradient(135deg, {{ $colors[0] }}, {{ $colors[1] }}); transition: all 0.3s ease;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fw-bold">الطلب رقم #{{ $order->id }}</span>
                <span class="badge bg-white text-dark shadow-sm px-3 py-2 rounded-pill">
                    {{ $statusText }}
                </span>
            </div>

            <div class="row">
                
                <div class="col-md-8">
                    <p><strong>المستخدم:</strong> {{ $order->user->name }}</p>
                    <p><strong>العنوان:</strong> {{ $order->address }}</p>
                    <p><strong>المجموع الجزئي:</strong> ل.س{{ $order->subtotal }}</p>
                    <p><strong>رسوم التوصيل:</strong> ل.س{{ $order->delivery_price }}</p>
                    <p><strong>الخصم:</strong> ل.س{{ $order->discount }}</p>
                    <p><strong>الإجمالي:</strong> ل.س{{ $order->total }}</p>

                    <p><strong>المنتجات:</strong></p>
                    <ul>
                        @foreach($order->items as $item)
                            <li>{{ $item->product->name }} × {{ $item->quantity }} (ل.س{{ $item->price }})</li>
                        @endforeach
                    </ul>

                  
                    @if(auth()->user()->role == 'admin')
                    <div class="d-flex flex-column gap-2 mt-2">
                        <form action="{{ route('orders.assignDriver', $order->id) }}" method="POST" class="d-flex gap-1 flex-wrap">
                            @csrf
                            <select name="driver_id" class="form-select form-select-sm d-inline-block w-auto">
                                <option value="">اختر السائق</option>
                                @foreach($drivers as $driver)
                                    <option value="{{ $driver->id }}" @selected($order->driver_id == $driver->id)>{{ $driver->name }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-primary btn-sm">تعيين السائق وقبول الطلب</button>
                        </form>

                        @if($order->driver_id && $order->status == 'pending')
                            <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="in_progress">
                                <button class="btn btn-success btn-sm">قبول</button>
                            </form>
                        @endif

                        @if($order->status == 'pending')
                            <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="cancelled">
                                <button class="btn btn-danger btn-sm">رفض</button>
                            </form>
                        @endif
                    </div>
                    @endif

              
                    @if(auth()->user()->role == 'driver' && in_array($order->status,['in_progress','on_the_way']))
                        <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST" class="d-inline mt-2">
                            @csrf
                            <select name="status" class="form-select form-select-sm d-inline w-auto">
                                <option value="">-- تحديث الحالة --</option>
                                <option value="on_the_way" @selected($order->status=='on_the_way')>في الطريق</option>
                                <option value="delivered" @selected($order->status=='delivered')>تم التوصيل</option>
                            </select>
                            <button class="btn btn-warning btn-sm">تحديث</button>
                        </form>
                    @endif
                </div>

                
                <div class="col-md-4">
                    <div id="map-{{ $order->id }}" style="width: 100%; height: 200px; border-radius: 10px; border: 1px solid #ddd;"></div>
                </div>
            </div>
        </div>
        @empty
        <p class="text-center">لا توجد طلبات.</p>
        @endforelse
    </div>
</div>

<style>
    .card:hover {
        transform: translateY(-5px) scale(1.01);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }
    .order-card ul {
        padding-left: 20px;
    }
    .order-card ul li {
        font-size: 0.9rem;
        margin-bottom: 3px;
    }
    .badge {
        font-size: 0.8rem;
        font-weight: 600;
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
