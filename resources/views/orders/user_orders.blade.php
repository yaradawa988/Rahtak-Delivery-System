@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4 text-center">طلباتي</h1>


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


    <div class="alert alert-info d-flex align-items-center mb-4" role="alert">
        <i class="bi bi-info-circle-fill me-2" style="font-size:1.2rem;"></i>
        <div>
            يمكنك إلغاء الطلب فقط إذا كان في حالة <strong>قيد الانتظار</strong>. 
            بعد أن يكون الطلب <strong>قيد التنفيذ</strong> أو <strong>في الطريق</strong> أو <strong>تم التوصيل</strong>، لا يمكن إلغاؤه.
        </div>
    </div>

    <div id="orders-list" class="row g-4">
        @forelse($orders as $order)
            @php
              
                $statusColors = [
                    'pending'     => ['bg' => '#fff8e1', 'text' => '#6c4f00', 'icon' => 'bi-hourglass-split'],
                    'in_progress' => ['bg' => '#e3f2fd', 'text' => '#0d47a1', 'icon' => 'bi-gear-fill'],
                    'on_the_way'  => ['bg' => '#fce4ec', 'text' => '#880e4f', 'icon' => 'bi-truck'],
                    'delivered'   => ['bg' => '#e8f5e9', 'text' => '#1b5e20', 'icon' => 'bi-check-circle-fill'],
                    'cancelled'   => ['bg' => '#ffebee', 'text' => '#b71c1c', 'icon' => 'bi-x-circle-fill'],
                ];

              
                $statusTranslations = [
                    'pending'     => 'قيد الانتظار',
                    'in_progress' => 'قيد التنفيذ',
                    'on_the_way'  => 'في الطريق',
                    'delivered'   => 'تم التوصيل',
                    'cancelled'   => 'تم الإلغاء',
                ];

                $color = $statusColors[$order->status]['bg'] ?? '#f5f5f5';
                $textColor = $statusColors[$order->status]['text'] ?? '#333';
                $icon = $statusColors[$order->status]['icon'] ?? 'bi-bell-fill';
                $statusText = $statusTranslations[$order->status] ?? $order->status;
            @endphp

            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm h-100" style="background: {{ $color }};">
                    <div class="card-header d-flex justify-content-between align-items-center" style="background: transparent; border: none;">
                        <span class="fw-bold"><i class="bi {{ $icon }} me-2"></i>طلب #{{ $order->id }}</span>
                        <span class="badge" style="background: {{ $textColor }}; color: #fff;">
                            {{ $statusText }}
                        </span>
                    </div>
                    <div class="card-body">
                        <p><strong>المتجر:</strong> {{ $order->store->name ?? 'غير متوفر' }}</p>
                        <p><strong>الإجمالي:</strong> ل.س{{ $order->total }}</p>
                        <p><strong>السائق:</strong> {{ $order->driver->name ?? 'لم يتم التعيين بعد' }}</p>
                        <p><strong>المنتجات:</strong></p>
                        <ul>
                            @foreach($order->items as $item)
                                <li>{{ $item->product->name }} × {{ $item->quantity }} (ل.س{{ $item->price }})</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="card-footer d-flex flex-column gap-2">
                    
                        @if($order->status == 'pending')
                        <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد أنك تريد إلغاء هذا الطلب؟');">
                            @csrf
                            <input type="hidden" name="status" value="cancelled">
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-x-circle me-1"></i>إلغاء الطلب
                            </button>
                        </form>
                        @else
                        <form action="{{ route('orders.cannotCancel', $order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-slash-circle me-1"></i>إلغاء الطلب غير متاح
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">لا يوجد لديك أي طلبات حتى الآن.</p>
        @endforelse
    </div>
</div>

<style>
    .card:hover {
        transform: translateY(-5px) scale(1.02);
        transition: all 0.3s;
        box-shadow: 0 8px 15px rgba(0,0,0,0.15);
    }
    ul {
        padding-left: 20px;
        margin-bottom: 0;
    }
    ul li {
        font-size: 0.9rem;
        margin-bottom: 2px;
    }
</style>
@endsection
